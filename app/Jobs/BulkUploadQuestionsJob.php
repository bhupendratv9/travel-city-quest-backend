<?php

namespace App\Jobs;

use App\Models\City;
use App\Models\Question;
use App\Models\JobProgress;
use App\Models\QuestionAnswer;
use App\Services\UploadService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;

class BulkUploadQuestionsJob implements ShouldQueue
{
    use Dispatchable,
        InteractsWithQueue,
        Queueable,
        SerializesModels;

    public $timeout = 7200;

    private string $path;

    public function __construct($path)
    {
        $this->path = $path;
    }

    public function handle(UploadService $uploadService)
    {
        try {

            $file = public_path($this->path);

            if (!file_exists($file)) {
                throw new \Exception(
                    'File not found: ' . $file
                );
            }

            $spreadsheet = IOFactory::load($file);

            $sheet = $spreadsheet->getActiveSheet();

            $images = $this->extractImages($sheet);

            $rows = $sheet->toArray();

            $total = count($rows) - 1;

            $progress = JobProgress::updateOrCreate(
                ['type' => 'upload'],
                [
                    'current' => 0,
                    'total' => $total,
                    'percentage' => 0,
                    'status' => 'running'
                ]
            );

            foreach ($rows as $index => $row) {

                if ($index === 0) {
                    continue;
                }

                if (empty($row[0])) {
                    continue;
                }

                $cityName = trim($row[0]);

                $city = City::where(
                    'city_name->en',
                    $cityName
                )->first();

                if (!$city) {

                    \Log::warning(
                        'City not found',
                        ['city' => $cityName]
                    );

                    continue;
                }

                /*
            |--------------------------------------------------------------------------
            | Trivia
            |--------------------------------------------------------------------------
            */

                $trivia = [];

                for ($i = 2; $i <= 6; $i++) {

                    if (!empty($row[$i])) {

                        $trivia[] =
                            trim($row[$i]);
                    }
                }

                /*
            |--------------------------------------------------------------------------
            | Question Types
            |--------------------------------------------------------------------------
            */

                $questionTypes = [];

                if (!empty($row[7])) {

                    $questionTypes =
                        array_map(
                            'trim',
                            explode(',', $row[7])
                        );
                }

                /*
            |--------------------------------------------------------------------------
            | Date From Excel
            |--------------------------------------------------------------------------
            */

                $displayDate = now();

                if (!empty($row[24])) {
                    try {
                        $displayDate = Carbon::createFromFormat('Y-m-d', trim($row[24]));
                    } catch (\Throwable $e) {
                        $displayDate = now();
                    }
                }

                /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

                $status = strtolower(
                    trim(
                        $row[25] ?? 'active'
                    )
                );

                if (
                    !in_array(
                        $status,
                        ['active', 'draft']
                    )
                ) {
                    $status = 'active';
                }

                /*
            |--------------------------------------------------------------------------
            | Prevent Duplicate
            |--------------------------------------------------------------------------
            */

                $question =
                    Question::firstOrCreate(

                        [
                            'city_id' => $city->id,
                            'display_date' => Carbon::parse(
                                $displayDate
                            )->format('Y-m-d')
                        ],

                        [

                            'title' => [
                                'en' => $cityName
                            ],

                            'city_aka' => [
                                'en' => trim(
                                    $row[1] ?? ''
                                )
                            ],

                            'trivia' => [
                                'en' => $trivia
                            ],

                            'city' =>
                            $city->city_name,

                            'state' =>
                            $city->state_name,

                            'question_type' => [
                                'en' =>
                                $questionTypes
                            ],

                            'status' =>
                            $status
                        ]
                    );

                /*
            |--------------------------------------------------------------------------
            | Answers + Images
            |--------------------------------------------------------------------------
            */

                $labelColumns = [
                    8,
                    10,
                    12,
                    14,
                    16,
                    18,
                    20,
                    22
                ];

                $imageColumns = [
                    9,
                    11,
                    13,
                    15,
                    17,
                    19,
                    21,
                    23
                ];

                foreach (
                    $labelColumns
                    as $key => $labelCol
                ) {

                    $imageCol =
                        $imageColumns[$key];

                    $excelColumn =
                        \PhpOffice\PhpSpreadsheet\Cell\Coordinate
                        ::stringFromColumnIndex(
                            $imageCol + 1
                        );

                    $coordinate =
                        $excelColumn .
                        ($index + 1);

                    $imageUrl = '';

                    if (
                        isset(
                            $images[$coordinate]
                        )
                    ) {

                        try {

                            // $uploaded =
                            //     $uploadService
                            //     ->uploadWebpFromPath(
                            //         $images[$coordinate],
                            //         'question-images'
                            //     );

                            $imageUrl =
                                $uploadService
                                ->uploadWebpFromPath(
                                    $images[$coordinate],
                                    'question-images'
                                );
                        } catch (
                            \Throwable $e
                        ) {

                            \Log::error(
                                'Image Upload Failed',
                                [
                                    'coordinate' =>
                                    $coordinate,
                                    'error' =>
                                    $e->getMessage()
                                ]
                            );
                        }
                    }

                    QuestionAnswer::create([

                        'question_id' =>
                        $question->id,

                        'label' => [

                            'en' => trim(
                                $row[$labelCol]
                                    ?? ''
                            )
                        ],

                        'image_url' =>
                        $imageUrl,

                        'is_correct' =>
                        $key < 4 ? 1 : 0
                    ]);
                }

                $progress->update([

                    'current' =>
                    $index,

                    'percentage' =>
                    round(
                        ($index / $total)
                            * 100
                    )
                ]);
            }

            $progress->update([

                'status' =>
                'completed',

                'percentage' =>
                100
            ]);

            TranslateMissingLanguagesJob::dispatch();
        } catch (\Throwable $e) {

            \Log::error(
                'Bulk Upload Failed',
                [
                    'message' =>
                    $e->getMessage(),
                    'file' =>
                    $e->getFile(),
                    'line' =>
                    $e->getLine()
                ]
            );

            throw $e;
        }
    }

    private function extractImages($worksheet): array
    {
        $images = [];

        foreach ($worksheet->getDrawingCollection() as $drawing) {

            $coordinate = $drawing->getCoordinates();

            if (
                $drawing instanceof
                \PhpOffice\PhpSpreadsheet\Worksheet\Drawing
            ) {

                $tempFile = tempnam(
                    sys_get_temp_dir(),
                    'excel_img_'
                );

                copy(
                    $drawing->getPath(),
                    $tempFile
                );

                $images[$coordinate] = $tempFile;
            } elseif (
                $drawing instanceof
                MemoryDrawing
            ) {

                $resource =
                    $drawing->getImageResource();

                ob_start();

                switch ($drawing->getMimeType()) {

                    case MemoryDrawing::MIMETYPE_JPEG:
                        imagejpeg($resource);
                        break;

                    case MemoryDrawing::MIMETYPE_GIF:
                        imagegif($resource);
                        break;

                    default:
                        imagepng($resource);
                        break;
                }

                $contents = ob_get_clean();

                $tempFile = tempnam(
                    sys_get_temp_dir(),
                    'excel_img_'
                );

                file_put_contents(
                    $tempFile,
                    $contents
                );

                $images[$coordinate] = $tempFile;
            }
        }

        return $images;
    }
}
