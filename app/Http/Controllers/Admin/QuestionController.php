<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\BulkUploadQuestionsJob;
use App\Models\Language;
use App\Models\City;
use App\Models\Question;
use App\Models\QuestionAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Services\UploadService;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use Stichoza\GoogleTranslate\GoogleTranslate;
use App\Jobs\TranslateMissingLanguagesJob;
use App\Models\JobProgress;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;

class QuestionController extends Controller
{
    /**
     * Display Questions
     */
    public function index(Request $request)
    {
        $query = Question::query();

        $date = $request->date ?? now()->toDateString();

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('title->en', 'like', "%{$search}%")
                    ->orWhere('city->en', 'like', "%{$search}%");
            });
        }

        $query->whereDate('display_date', $date);

        if ($request->filled('city')) {
            $query->where('city->en', $request->city);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('display_date', [
                $request->from_date,
                $request->to_date
            ]);
        }

        $questions = $query
            ->with('answers')
            ->latest()
            ->paginate(10);

        $cities = Question::select('city')
            ->distinct()
            ->pluck('city');

        return view('question.index', compact(
            'questions',
            'cities',
            'date'
        ));
    }

    public function create()
    {
        $languages = Language::where('is_active', '1')->get();
        $cities = City::where('status', '1')->get();

        return view('question.create', compact(
            'languages',
            'cities'
        ));
    }

    /**
     * Store Question
     */
    public function uploadImages(Request $request)
    {
        $request->validate([
            'images'   => ['required', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $uploadedImages = [];

        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $image) {

                $filename = time() . '_' . uniqid() . '.' .
                    $image->getClientOriginalExtension();

                $path = public_path('uploads/questions');

                if (!File::exists($path)) {
                    File::makeDirectory($path, 0755, true);
                }

                $image->move($path, $filename);

                $uploadedImages[] = [
                    'url' => asset('uploads/questions/' . $filename),
                    'path' => 'uploads/questions/' . $filename,
                ];
            }
        }

        return response()->json([
            'success' => true,
            'images' => $uploadedImages,
        ]);
    }


    // public function store(Request $request, UploadService $uploadService)
    // {
    //     // dd($request->all());
    //     $request->validate([

    //         'title' => [
    //             'nullable',
    //             'array',
    //         ],

    //         'title.*' => [
    //             'nullable',
    //             'string',
    //             'max:255'
    //         ],

    //         'trivia' => [
    //             'required',
    //             'array'
    //         ],

    //         'trivia.*' => [
    //             'required',
    //             'array'
    //         ],

    //         'trivia.*.*' => [
    //             'required',
    //             'string'
    //         ],

    //         'city' => [
    //             'required',
    //             'exists:cities,id'
    //         ],

    //         'question_type' => [
    //             'nullable',
    //             'array'
    //         ],

    //         'question_type.*' => [
    //             'nullable',
    //             'string',
    //             'max:100'
    //         ],

    //         'display_date' => [
    //             'required',
    //             'date'
    //         ],

    //         'status' => [
    //             'required',
    //             'in:active,draft,archived'
    //         ],

    //         'answers' => [
    //             'required',
    //             'array',
    //             'size:8'
    //         ],

    //         'answers.*.label' => [
    //             'nullable',
    //             'array'
    //         ],

    //         'answers.*.label.*' => [
    //             'nullable',
    //             'string',
    //             'max:255'
    //         ],

    //         'answers.*.image' => [
    //             'required',
    //             'image',
    //             'mimes:jpg,jpeg,png,webp'
    //         ],

    //         'answers.*.is_correct' => [
    //             'nullable'
    //         ],

    //     ]);

    //     $exists = Question::where('city_id', $request->city)
    //         ->whereDate('display_date', $request->display_date)
    //         ->exists();

    //     if ($exists) {
    //         return back()
    //             ->withInput()
    //             ->with('error', 'A question for this city on this date already exists.');
    //     }

    //     $correctAnswers = collect($request->answers)
    //         ->filter(function ($answer) {
    //             return !empty($answer['is_correct']) && $answer['is_correct'] == 1;
    //         })
    //         ->count();

    //     if ($correctAnswers !== 4) {

    //         return back()
    //             ->withInput()
    //             ->with(
    //                 'error',
    //                 'Exactly 4 correct answers are required.'
    //             );
    //     }

    //     DB::beginTransaction();

    //     try {

    //         $city = City::findOrFail($request->city);

    //         $question = Question::create([

    //             'title' => $request->title,

    //             'trivia' => $request->trivia,
    //             // 'trivia' => json_encode($request->trivia),

    //             'city_id' => $city->id,

    //             'city' => $city->city_name,

    //             'question_type' => $request->question_type,

    //             'display_date' => $request->display_date,

    //             'status' => $request->status,
    //         ]);

    //         foreach ($request->answers as $answer) {

    //             $imagePath = isset($answer['image'])
    //                 ? $uploadService->uploadWebp(
    //                     $answer['image'],
    //                     'uploads/questions',
    //                     'question-answer'
    //                 )
    //                 : null;

    //             $question->answers()->create([
    //                 'label' => $answer['label'],
    //                 'image_url' => $imagePath,
    //                 'is_correct' => (int)($answer['is_correct'] ?? 0) === 1 ? 1 : 0,
    //             ]);
    //         }

    //         DB::commit();

    //         return redirect()
    //             ->route('question.index')
    //             ->with(
    //                 'success',
    //                 'Question created successfully.'
    //             );
    //     } catch (\Throwable $e) {

    //         DB::rollBack();

    //         return back()
    //             ->withInput()
    //             ->with(
    //                 'error',
    //                 $e->getMessage()
    //             );
    //     }
    // }
    public function store(Request $request, UploadService $uploadService)
    {
        $request->validate([
            'title' => ['nullable', 'array'],
            'title.*' => ['nullable', 'string', 'max:255'],

            'city_aka' => ['nullable', 'array'],
            'city_aka.*' => ['nullable', 'string', 'max:255'],

            'trivia' => ['required', 'array'],
            'trivia.*' => ['required', 'array'],
            'trivia.*.*' => ['required', 'string'],

            'city' => ['required', 'exists:cities,id'],

            'question_type' => ['nullable', 'array'],
            'question_type.*' => ['nullable', 'string', 'max:100'],

            'display_date' => ['required', 'date'],
            'status' => ['required', 'in:active,draft,archived'],

            'answers' => ['required', 'array', 'size:8'],

            'answers.*.label' => ['nullable', 'array'],
            'answers.*.label.*' => ['nullable', 'string', 'max:255'],

            'answers.*.image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp'],

            'answers.*.is_correct' => ['nullable'],
        ]);

        $city = City::findOrFail($request->city);

        DB::beginTransaction();

        try {

            $question = Question::create([
                'title' => $request->title ?? [],
                'city_aka' => $request->city_aka ?? [],
                'trivia' => $request->trivia ?? [],
                'city_id' => $city->id,
                'city' => $city->city_name,
                'state' => $city->state_name,
                'question_type' => $request->question_type ?? [],
                'display_date' => $request->display_date,
                'status' => $request->status,
            ]);

            foreach ($request->answers as $answer) {

                $imagePath = isset($answer['image'])
                    ? $uploadService->uploadWebp(
                        $answer['image'],
                        'uploads/questions',
                        'question-answer'
                    )
                    : null;

                $question->answers()->create([
                    'label' => $answer['label'] ?? [],
                    'image_url' => $imagePath,
                    'is_correct' => (int)($answer['is_correct'] ?? 0) === 1 ? 1 : 0,
                ]);
            }

            DB::commit();

            // return redirect()
            //     ->route('question.index')
            //     ->with('success', 'Question created successfully.');
            return redirect()->route('question.index', [
                'date' => $question->display_date instanceof \Carbon\Carbon
                    ? $question->display_date->format('Y-m-d')
                    : $question->display_date,
            ])->with('success', 'Question created successfully.');
        } catch (\Throwable $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function toggleStatus(Question $question)
    {
        $question->status =
            $question->status === 'active'
            ? 'draft'
            : 'active';

        $question->save();

        return back()->with(
            'success',
            'Question status updated successfully.'
        );
    }
    /**
     * Edit Form
     */
    public function edit(Question $question)
    {
        $languages = Language::where('is_active', '1')->get();
        $cities = City::where('status', '1')->get();
        // $translations = $question->translations
        //     ->keyBy('locale');

        return view('question.edit', compact(
            'question',
            'languages',
            'cities'
        ));
    }

    /**
     * Update Question
     */
    // public function update(Request $request, Question $question)
    // {
    //     // dd($request->all());
    //     $request->validate([
    //         'title' => ['nullable', 'array'],
    //         'title.*' => ['nullable', 'string', 'max:255'],

    //         'trivia' => ['required', 'array'],
    //         'trivia.*' => ['required', 'array'],      // language level
    //         'trivia.*.*' => ['required', 'string'],   // actual text items

    //         'city' => ['required', 'exists:cities,id'],

    //         'question_type' => ['nullable', 'array'],
    //         'question_type.*' => ['nullable', 'string', 'max:100'],

    //         'display_date' => ['required', 'date'],
    //         'status' => ['required', 'in:active,draft,archived'],

    //         'answers' => ['required', 'array', 'size:8'],

    //         'answers.*.label' => ['nullable', 'array'],
    //         'answers.*.label.*' => ['nullable', 'string', 'max:255'],

    //         'answers.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],

    //         'answers.*.is_correct' => ['nullable'],

    //         'answers.*.id' => ['nullable', 'exists:question_answers,id'],
    //     ]);

    //     $exists = Question::where('city_id', $request->city)
    //         ->whereDate('display_date', $request->display_date)
    //         ->where('id', '!=', $question->id)
    //         ->exists();

    //     if ($exists) {
    //         return back()
    //             ->withInput()
    //             ->with('error', 'Another question already exists for this city on this date.');
    //     }

    //     DB::beginTransaction();

    //     try {

    //         $city = City::findOrFail($request->city);

    //         // ✅ update question
    //         $question->update([
    //             'title' => $request->title,
    //             'trivia' => $request->trivia,
    //             'city_id' => $city->id,
    //             'city' => $city->city_name,
    //             'question_type' => $request->question_type,
    //             'display_date' => $request->display_date,
    //             'status' => $request->status,
    //         ]);

    //         foreach ($request->answers as $answer) {

    //             $model = null;

    //             if (!empty($answer['id'])) {
    //                 $model = QuestionAnswer::find($answer['id']);
    //             }

    //             $imagePath = $model?->image_url;

    //             // upload new image
    //             if (isset($answer['image'])) {

    //                 $imagePath = app(UploadService::class)->uploadWebp(
    //                     $answer['image'],
    //                     'uploads/questions',
    //                     'question-answer'
    //                 );
    //             }

    //             if ($model) {
    //                 $model->update([
    //                     'label' => $answer['label'],
    //                     'image_url' => $imagePath,
    //                     'is_correct' => (int)($answer['is_correct'] ?? 0) === 1 ? 1 : 0,
    //                 ]);
    //             } else {
    //                 $question->answers()->create([
    //                     'label' => $answer['label'],
    //                     'image_url' => $imagePath,
    //                     'is_correct' => (int)($answer['is_correct'] ?? 0) === 1 ? 1 : 0,
    //                 ]);
    //             }
    //         }

    //         DB::commit();

    //         return redirect()->route('question.index')
    //             ->with('success', 'Question updated successfully.');
    //     } catch (\Throwable $e) {

    //         DB::rollBack();

    //         return back()->withInput()->with('error', $e->getMessage());
    //     }
    // }

    public function update(Request $request, Question $question)
    {
        $request->validate([
            'title' => ['nullable', 'array'],
            'title.*' => ['nullable', 'string', 'max:255'],

            'city_aka' => ['nullable', 'array'],
            'city_aka.*' => ['nullable', 'string', 'max:255'],

            'trivia' => ['required', 'array'],
            'trivia.*' => ['required', 'array'],
            'trivia.*.*' => ['required', 'string'],

            'city' => ['required', 'exists:cities,id'],

            'question_type' => ['nullable', 'array'],
            'question_type.*' => ['nullable', 'string', 'max:100'],

            'display_date' => ['required', 'date'],
            'status' => ['required', 'in:active,draft,archived'],

            'answers' => ['required', 'array', 'size:8'],

            'answers.*.label' => ['nullable', 'array'],
            'answers.*.label.*' => ['nullable', 'string', 'max:255'],

            'answers.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],

            'answers.*.is_correct' => ['nullable'],
            'answers.*.id' => ['nullable', 'exists:question_answers,id'],
        ]);

        $city = City::findOrFail($request->city);

        DB::beginTransaction();

        try {



            $question->update([
                'title' => array_merge($question->title ?? [], $request->title ?? []),
                'city_aka' => array_merge($question->city_aka ?? [], $request->city_aka ?? []),
                'trivia' => array_merge($question->trivia ?? [], $request->trivia ?? []),
                'question_type' => array_merge($question->question_type ?? [], $request->question_type ?? []),

                'city_id' => $city->id,
                'city' => $city->city_name,
                'state' => $city->state_name,
                'display_date' => $request->display_date,
                'status' => $request->status,
            ]);



            foreach ($request->answers as $answer) {

                $model = !empty($answer['id'])
                    ? QuestionAnswer::find($answer['id'])
                    : null;

                $imagePath = $model?->image_url;

                if (isset($answer['image'])) {
                    $imagePath = app(UploadService::class)->uploadWebp(
                        $answer['image'],
                        'uploads/questions',
                        'question-answer'
                    );
                }

                if ($model) {
                    $model->update([
                        'label' => array_merge($model->label ?? [], $answer['label'] ?? []),
                        'image_url' => $imagePath,
                        'is_correct' => (int)($answer['is_correct'] ?? 0) === 1 ? 1 : 0,
                    ]);
                } else {
                    $question->answers()->create([
                        'label' => $answer['label'] ?? [],
                        'image_url' => $imagePath,
                        'is_correct' => (int)($answer['is_correct'] ?? 0) === 1 ? 1 : 0,
                    ]);
                }
            }

            DB::commit();

            // return redirect()
            //     ->route('question.index')
            //     ->with('success', 'Question updated successfully.');
            return redirect()->route('question.index', [
                'date' => $question->display_date instanceof \Carbon\Carbon
                    ? $question->display_date->format('Y-m-d')
                    : $question->display_date,
            ])->with('success', 'Question created successfully.');
        } catch (\Throwable $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Delete Question
     */
    public function destroy(Question $question)
    {
        DB::beginTransaction();

        try {

            foreach ($question->answers as $answer) {

                if ($answer->image_url && file_exists(public_path($answer->image_url))) {
                    unlink(public_path($answer->image_url));
                }

                $answer->delete();
            }
            $question->delete();

            DB::commit();

            return redirect()
                ->route('question.index')
                ->with('success', 'Question deleted successfully.');
        } catch (\Throwable $e) {

            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }



    // public function calendar(Request $request)
    // {
    //     $month = $request->month ?? now()->month;
    //     $year  = $request->year ?? now()->year;

    //     $start = Carbon::create($year, $month, 1)->startOfMonth();
    //     $end   = Carbon::create($year, $month, 1)->endOfMonth();

    //     $questionDates = Question::whereBetween('display_date', [$start, $end])
    //         ->pluck('display_date')
    //         ->map(function ($date) {
    //             return Carbon::parse($date)->format('Y-m-d');
    //         })
    //         ->toArray();

    //     return view('question.calendar', compact(
    //         'month',
    //         'year',
    //         'questionDates'
    //     ));
    // }

    public function calendar(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year  = $request->year ?? now()->year;

        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end   = Carbon::create($year, $month, 1)->endOfMonth();

        $questions = Question::with('answers')
            ->whereBetween('display_date', [$start, $end])
            ->get();

        $questionDates = $questions
            ->pluck('display_date')
            ->map(function ($date) {
                return Carbon::parse($date)->format('Y-m-d');
            })
            ->toArray();

        $questionsByDate = $questions->keyBy(function ($question) {
            return Carbon::parse(
                $question->display_date
            )->format('Y-m-d');
        });

        return view('question.calendar', compact(
            'month',
            'year',
            'questionDates',
            'questionsByDate'
        ));
    }

    public function bulkUploadForm()
    {
        return view('question.bulk-upload');
    }
    public function bulkUpload(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls']
        ]);

        $file = $request->file('file');



        $spreadsheet = IOFactory::load(
            $file->getRealPath()
        );

        $rows = $spreadsheet
            ->getActiveSheet()
            ->toArray();

        $errors = [];

        foreach ($rows as $index => $row) {

            // Skip Header Row
            if ($index === 0) {
                continue;
            }

            // Skip Fully Empty Rows
            if (empty(array_filter($row))) {
                continue;
            }



            $cityName = trim($row[0] ?? '');

            if (empty($cityName)) {

                $errors[] =
                    "Row " . ($index + 1) .
                    ": City is missing.";

                continue;
            }

            $cityExists = City::whereRaw(
                "LOWER(JSON_UNQUOTE(JSON_EXTRACT(city_name, '$.en'))) = ?",
                [strtolower(trim($cityName))]
            )->exists();

            if (!$cityExists) {

                $errors[] =
                    "Row " . ($index + 1) .
                    ": City '{$cityName}' is not mapped in cities table.";

                continue;
            }



            if (empty($row[24])) {

                $errors[] =
                    "Row " . ($index + 1) .
                    ": Display date is missing.";

                continue;
            }

            try {

                // Excel Date Number
                if (is_numeric($row[24])) {

                    Date::excelToDateTimeObject(
                        $row[24]
                    );
                }
                // Normal Date String
                else {

                    Carbon::parse(
                        trim($row[24])
                    );
                }
            } catch (\Exception $e) {

                $errors[] =
                    "Row " . ($index + 1) .
                    ": Invalid display date format.";
            }
        }


        if (!empty($errors)) {

            return back()
                ->with('upload_errors', $errors)
                ->withInput();
        }


        $uploadPath = public_path(
            'uploads/bulkUploads'
        );

        if (!file_exists($uploadPath)) {

            mkdir(
                $uploadPath,
                0777,
                true
            );
        }

        $filename =
            time() .
            '_' .
            $file->getClientOriginalName();

        $file->move(
            $uploadPath,
            $filename
        );

        $path =
            'uploads/bulkUploads/' .
            $filename;


        BulkUploadQuestionsJob::dispatch(
            $path
        );

        return back()->with(
            'success',
            'Upload started in background.'
        );
    }

    // public function bulkUpload(
    //     Request $request,
    //     UploadService $uploadService
    // ) {
    //     $request->validate([
    //         'file' => ['required', 'file', 'mimes:xlsx,xls'],
    //     ]);

    //     $autoTranslate =
    //         $request->boolean('auto_translate');

    //     $languages = Language::where(
    //         'is_active',
    //         1
    //     )
    //         ->where('code', '!=', 'en')
    //         ->get();

    //     DB::beginTransaction();

    //     try {

    //         $spreadsheet = IOFactory::load(
    //             $request->file('file')->getPathname()
    //         );

    //         $worksheet = $spreadsheet->getActiveSheet();

    //         $rows = $worksheet->toArray();

    //         $totalRows = collect($rows)
    //             ->slice(1)
    //             ->filter(fn($row) => !empty(trim($row[0] ?? '')))
    //             ->count();

    //         $processedRows = 0;

    //         Cache::put('bulk_upload_progress', [
    //             'status' => 'running',
    //             'current' => 0,
    //             'total' => $totalRows,
    //             'percentage' => 0,
    //             'updated_at' => now()->format('Y-m-d H:i:s'),
    //         ], now()->addDay());

    //         $images = $this->extractImages($worksheet);

    //         foreach ($rows as $rowIndex => $row) {

    //             // Skip header
    //             if ($rowIndex === 0) {
    //                 continue;
    //             }

    //             // Skip empty rows
    //             if (empty(trim($row[0] ?? ''))) {
    //                 continue;
    //             }

    //             $excelRow = $rowIndex + 1;

    //             $cityName = trim($row[0]);

    //             /*
    //         |--------------------------------------------------------------------------
    //         | Find City
    //         |--------------------------------------------------------------------------
    //         */
    //             $city = City::query()
    //                 ->where('city_name->en', $cityName)
    //                 ->orWhere('city_name', $cityName)
    //                 ->first();

    //             if (!$city) {
    //                 throw new \Exception(
    //                     "City not found: {$cityName}"
    //                 );
    //             }

    //             /*
    //         |--------------------------------------------------------------------------
    //         | Date
    //         |--------------------------------------------------------------------------
    //         */
    //             $displayDate = null;

    //             if (!empty($row[24])) {

    //                 if (is_numeric($row[24])) {

    //                     $displayDate =
    //                         \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject(
    //                             $row[24]
    //                         )->format('Y-m-d');
    //                 } else {

    //                     $displayDate = date(
    //                         'Y-m-d',
    //                         strtotime($row[24])
    //                     );
    //                 }
    //             }

    //             /*
    //         |--------------------------------------------------------------------------
    //         | Duplicate Check
    //         |--------------------------------------------------------------------------
    //         */
    //             $exists = Question::where(
    //                 'city_id',
    //                 $city->id
    //             )
    //                 ->whereDate(
    //                     'display_date',
    //                     $displayDate
    //                 )
    //                 ->exists();

    //             if ($exists) {
    //                 continue;
    //             }

    //             /*
    //         |--------------------------------------------------------------------------
    //         | Trivia
    //         |--------------------------------------------------------------------------
    //         */
    //             $trivia = [];

    //             for ($i = 2; $i <= 6; $i++) {

    //                 if (!empty(trim($row[$i] ?? ''))) {
    //                     $trivia[] = trim($row[$i]);
    //                 }
    //             }

    //             /*
    //         |--------------------------------------------------------------------------
    //         | Question Type
    //         |--------------------------------------------------------------------------
    //         */
    //             $questionTypes = [];

    //             if (!empty($row[7])) {

    //                 $questionTypes = array_map(
    //                     'trim',
    //                     explode(',', $row[7])
    //                 );
    //             }

    //             /*
    //         |--------------------------------------------------------------------------
    //         | Status
    //         |--------------------------------------------------------------------------
    //         */
    //             $status = strtolower(
    //                 trim($row[25] ?? 'draft')
    //             );

    //             $status = match ($status) {
    //                 'active' => 'active',
    //                 'draft' => 'draft',
    //                 'archived' => 'archived',
    //                 default => 'draft',
    //             };

    //             /*
    //         |--------------------------------------------------------------------------
    //         | Create Question
    //         |--------------------------------------------------------------------------
    //         */
    //             $question = Question::create([

    //                 // 'title' => [
    //                 //     'en' => $cityName,
    //                 // ],

    //                 // 'city_aka' => [
    //                 //     'en' => trim($row[1] ?? ''),
    //                 // ],

    //                 // 'trivia' => [
    //                 //     'en' => $trivia,
    //                 // ],
    //                 'title' => $this->buildTranslations(
    //                     $cityName,
    //                     $autoTranslate,
    //                     $languages
    //                 ),

    //                 'city_aka' => $this->buildTranslations(
    //                     trim($row[1] ?? ''),
    //                     $autoTranslate,
    //                     $languages
    //                 ),

    //                 'trivia' => $this->buildArrayTranslations(
    //                     $trivia,
    //                     $autoTranslate,
    //                     $languages
    //                 ),

    //                 'city_id' => $city->id,

    //                 'city' => $city->city_name,

    //                 'state' => $city->state_name,

    //                 // 'question_type' => [
    //                 //     'en' => $questionTypes,
    //                 // ],

    //                 'question_type' => $this->buildArrayTranslations(
    //                     $questionTypes,
    //                     $autoTranslate,
    //                     $languages
    //                 ),

    //                 'display_date' => $displayDate,

    //                 'status' => $status,
    //             ]);

    //             /*
    //         |--------------------------------------------------------------------------
    //         | Answer Mapping
    //         |--------------------------------------------------------------------------
    //         */
    //             $answerMap = [

    //                 [
    //                     'label_index' => 8,
    //                     'image_column' => 'J',
    //                     'is_correct' => 1,
    //                 ],

    //                 [
    //                     'label_index' => 10,
    //                     'image_column' => 'L',
    //                     'is_correct' => 1,
    //                 ],

    //                 [
    //                     'label_index' => 12,
    //                     'image_column' => 'N',
    //                     'is_correct' => 1,
    //                 ],

    //                 [
    //                     'label_index' => 14,
    //                     'image_column' => 'P',
    //                     'is_correct' => 1,
    //                 ],

    //                 [
    //                     'label_index' => 16,
    //                     'image_column' => 'R',
    //                     'is_correct' => 0,
    //                 ],

    //                 [
    //                     'label_index' => 18,
    //                     'image_column' => 'T',
    //                     'is_correct' => 0,
    //                 ],

    //                 [
    //                     'label_index' => 20,
    //                     'image_column' => 'V',
    //                     'is_correct' => 0,
    //                 ],

    //                 [
    //                     'label_index' => 22,
    //                     'image_column' => 'X',
    //                     'is_correct' => 0,
    //                 ],
    //             ];

    //             foreach ($answerMap as $answer) {

    //                 $coordinate =
    //                     $answer['image_column'] . $excelRow;

    //                 if (!isset($images[$coordinate])) {

    //                     throw new \Exception(
    //                         "Missing image at {$coordinate}"
    //                     );
    //                 }

    //                 $imagePath =
    //                     $uploadService->uploadWebpFromPath(
    //                         $images[$coordinate],
    //                         'uploads/questions',
    //                         'question-answer'
    //                     );

    //                 $question->answers()->create([

    //                     'label' => $this->buildTranslations(
    //                         trim(
    //                             $row[$answer['label_index']] ?? ''
    //                         ),
    //                         $autoTranslate,
    //                         $languages
    //                     ),

    //                     'image_url' => $imagePath,

    //                     'is_correct' => $answer['is_correct'],
    //                 ]);
    //             }

    //             /*
    //         |--------------------------------------------------------------------------
    //         | Validate Answer Count
    //         |--------------------------------------------------------------------------
    //         */
    //             if (
    //                 $question->answers()->count() !== 8
    //             ) {
    //                 throw new \Exception(
    //                     "Question {$cityName} does not contain exactly 8 answers."
    //                 );
    //             }
    //         }

    //         $processedRows++;

    //         Cache::put('bulk_upload_progress', [
    //             'status' => 'running',
    //             'current' => $processedRows,
    //             'total' => $totalRows,
    //             'percentage' => round(
    //                 ($processedRows / max($totalRows, 1)) * 100,
    //                 2
    //             ),
    //             'updated_at' => now()->format('Y-m-d H:i:s'),
    //         ], now()->addDay());

    //         DB::commit();

    //         Cache::put('bulk_upload_progress', [
    //             'status' => 'completed',
    //             'current' => $processedRows,
    //             'total' => $totalRows,
    //             'percentage' => 100,
    //             'updated_at' => now()->format('Y-m-d H:i:s'),
    //         ], now()->addDay());

    //         return redirect()
    //             ->route('question.index')
    //             ->with(
    //                 'success',
    //                 'Questions uploaded successfully.'
    //             );
    //     } catch (\Throwable $e) {

    //         DB::rollBack();

    //         Cache::put('bulk_upload_progress', [
    //             'status' => 'failed',
    //             'current' => 0,
    //             'total' => 0,
    //             'percentage' => 0,
    //             'message' => $e->getMessage(),
    //             'updated_at' => now()->format('Y-m-d H:i:s'),
    //         ], now()->addDay());

    //         return back()
    //             ->withInput()
    //             ->with(
    //                 'error',
    //                 $e->getMessage()
    //             );
    //     }
    // }

    public function bulkUploadProgress()
    {
        return response()->json(
            JobProgress::where(
                'type',
                'upload'
            )->first()
        );
    }

    // public function translateMissingLanguages()
    // {
    //     try {

    //         $languages = Language::where('is_active', 1)
    //             ->where('code', '!=', 'en')
    //             ->get();

    //         $questions = Question::with('answers')->get();

    //         foreach ($questions as $question) {

    //             $title = $question->title ?? [];
    //             $cityAka = $question->city_aka ?? [];
    //             $trivia = $question->trivia ?? [];
    //             $questionType = $question->question_type ?? [];

    //             foreach ($languages as $language) {

    //                 $code = $language->code;

    //                 /*
    //             |--------------------------------------------------------------------------
    //             | TITLE
    //             |--------------------------------------------------------------------------
    //             */
    //                 if (
    //                     isset($title['en']) &&
    //                     !isset($title[$code])
    //                 ) {

    //                     $title[$code] = $this->translateText(
    //                         (string) $title['en'],
    //                         $code
    //                     );
    //                 }

    //                 /*
    //             |--------------------------------------------------------------------------
    //             | CITY AKA
    //             |--------------------------------------------------------------------------
    //             */
    //                 if (
    //                     isset($cityAka['en']) &&
    //                     !isset($cityAka[$code])
    //                 ) {

    //                     $cityAka[$code] = $this->translateText(
    //                         (string) $cityAka['en'],
    //                         $code
    //                     );
    //                 }

    //                 /*
    //             |--------------------------------------------------------------------------
    //             | TRIVIA
    //             |--------------------------------------------------------------------------
    //             */
    //                 if (
    //                     isset($trivia['en']) &&
    //                     !isset($trivia[$code])
    //                 ) {

    //                     $translatedTrivia = [];

    //                     if (is_array($trivia['en'])) {

    //                         foreach ($trivia['en'] as $item) {

    //                             $translatedTrivia[] =
    //                                 $this->translateText(
    //                                     (string) $item,
    //                                     $code
    //                                 );
    //                         }
    //                     } else {

    //                         $translatedTrivia[] =
    //                             $this->translateText(
    //                                 (string) $trivia['en'],
    //                                 $code
    //                             );
    //                     }

    //                     $trivia[$code] = $translatedTrivia;
    //                 }

    //                 /*
    //             |--------------------------------------------------------------------------
    //             | QUESTION TYPE
    //             |--------------------------------------------------------------------------
    //             */
    //                 if (
    //                     isset($questionType['en']) &&
    //                     !isset($questionType[$code])
    //                 ) {

    //                     if (is_array($questionType['en'])) {

    //                         $translatedTypes = [];

    //                         foreach (
    //                             $questionType['en']
    //                             as $item
    //                         ) {

    //                             $translatedTypes[] =
    //                                 $this->translateText(
    //                                     (string) $item,
    //                                     $code
    //                                 );
    //                         }

    //                         $questionType[$code] =
    //                             $translatedTypes;
    //                     } else {

    //                         $questionType[$code] =
    //                             $this->translateText(
    //                                 (string) $questionType['en'],
    //                                 $code
    //                             );
    //                     }
    //                 }
    //             }

    //             $question->update([
    //                 'title' => $title,
    //                 'city_aka' => $cityAka,
    //                 'trivia' => $trivia,
    //                 'question_type' => $questionType,
    //             ]);

    //             /*
    //         |--------------------------------------------------------------------------
    //         | ANSWERS
    //         |--------------------------------------------------------------------------
    //         */
    //             foreach (
    //                 $question->answers
    //                 as $answer
    //             ) {

    //                 $labels = $answer->label ?? [];

    //                 foreach (
    //                     $languages
    //                     as $language
    //                 ) {

    //                     $code =
    //                         $language->code;

    //                     if (
    //                         isset($labels['en']) &&
    //                         !isset($labels[$code])
    //                     ) {

    //                         $labels[$code] =
    //                             $this->translateText(
    //                                 (string) $labels['en'],
    //                                 $code
    //                             );
    //                     }
    //                 }

    //                 $answer->update([
    //                     'label' => $labels,
    //                 ]);
    //             }
    //         }

    //         return back()->with(
    //             'success',
    //             'Missing translations generated successfully.'
    //         );
    //     } catch (\Throwable $e) {

    //         return back()->with(
    //             'error',
    //             $e->getMessage()
    //         );
    //     }
    // }

    public function translateMissingLanguages()
    {
        Cache::put('translation_progress', [
            'status' => 'running',
            'current' => 0,
            'total' => 0,
            'percentage' => 0,
        ], now()->addDay());

        TranslateMissingLanguagesJob::dispatch();

        return back()->with(
            'success',
            'Translation started in background.'
        );
    }

    public function translationProgress()
    {
        return response()->json(
            JobProgress::where(
                'type',
                'translation'
            )->first()
        );
    }

    private function extractImages($worksheet): array
    {
        $images = [];

        foreach (
            $worksheet->getDrawingCollection()
            as $drawing
        ) {

            $coordinate =
                $drawing->getCoordinates();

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
                \PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing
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

    // private function translateText(
    //     string $text,
    //     string $targetLanguage
    // ): string {

    //     if (empty($text)) {
    //         return '';
    //     }

    //     try {

    //         return GoogleTranslate::trans(
    //             $text,
    //             $targetLanguage,
    //             'en'
    //         );
    //     } catch (\Throwable $e) {

    //         return $text;
    //     }
    // }

    private function translateText(
        string $text,
        string $language
    ): string {

        $cacheKey =
            'translation_' .
            md5($language . '_' . $text);

        return Cache::rememberForever(
            $cacheKey,
            function () use (
                $text,
                $language
            ) {

                try {

                    static $translator = [];

                    if (
                        !isset(
                            $translator[$language]
                        )
                    ) {

                        $translator[$language] =
                            new GoogleTranslate(
                                $language
                            );

                        $translator[$language]
                            ->setSource('en');
                    }

                    return $translator[$language]
                        ->translate($text);
                } catch (\Throwable $e) {

                    return $text;
                }
            }
        );
    }

    private function buildTranslations(
        string $text,
        bool $autoTranslate,
        $languages
    ): array {

        $result = [
            'en' => $text
        ];

        if (!$autoTranslate) {
            return $result;
        }

        foreach ($languages as $language) {

            $result[$language->code] =
                $this->translateText(
                    $text,
                    $language->code
                );
        }

        return $result;
    }

    private function buildArrayTranslations(
        array $items,
        bool $autoTranslate,
        $languages
    ): array {

        $result = [
            'en' => $items
        ];

        if (!$autoTranslate) {
            return $result;
        }

        foreach ($languages as $language) {

            $translatedItems = [];

            foreach ($items as $item) {

                $translatedItems[] =
                    $this->translateText(
                        $item,
                        $language->code
                    );
            }

            $result[$language->code] =
                $translatedItems;
        }

        return $result;
    }

    public function translateMissing(Request $request, Question $question)
    {
        $languages = Language::where('is_active', 1)
            ->pluck('code')
            ->toArray();

        $fields = [
            'title',
            'city',
            'state',
            'city_aka',
            'trivia',
            'question_type',
        ];

        $updates = [];

        foreach ($fields as $field) {

            $data = $question->{$field} ?? [];

            if (!is_array($data)) {
                continue;
            }

            $english = $data['en'] ?? null;

            if (empty($english)) {
                continue;
            }

            foreach ($languages as $lang) {

                if ($lang == 'en') {
                    continue;
                }

                // translate only if value truly missing
                $needsTranslation = false;

                if (!isset($data[$lang])) {

                    $needsTranslation = true;
                } elseif (is_string($data[$lang])) {

                    $needsTranslation = trim($data[$lang]) === '';
                } elseif (is_array($data[$lang])) {

                    $needsTranslation = empty(array_filter(
                            $data[$lang],
                            fn($v) => trim((string)$v) !== ''
                        ));
                }

                if (!$needsTranslation) {
                    continue;
                }

                try {

                    $translator = new GoogleTranslate();

                    $translator->setSource('en');
                    $translator->setTarget($lang);

                    // arrays (question_type)
                    if (is_array($english)) {

                        $translated = [];

                        foreach ($english as $item) {

                            $translated[] = !empty($item)
                                ? $translator->translate($item)
                                : '';
                        }

                        $data[$lang] = $translated;
                    } else {

                        $translatedText = $translator->translate($english);

                        $data[$lang] = trim($translatedText) !== ''
                            ? $translatedText
                            : $english;
                    }
                } catch (\Exception $e) {

                    \Log::error(
                        "Question {$question->id} | {$field} | {$lang} => "
                            . $e->getMessage()
                    );
                }
            }

            $updates[$field] = $data;
        }

        $question->update($updates);


        foreach ($question->answers as $answer) {

            $labels = $answer->label ?? [];

            if (!is_array($labels)) {
                continue;
            }

            $english = $labels['en'] ?? null;

            if (empty($english)) {
                continue;
            }

            foreach ($languages as $lang) {

                if ($lang == 'en') {
                    continue;
                }

                $needsTranslation = !isset($labels[$lang])
                    || trim((string)$labels[$lang]) === '';

                if (!$needsTranslation) {
                    continue;
                }

                try {

                    $translator = new GoogleTranslate();

                    $translator->setSource('en');
                    $translator->setTarget($lang);

                    $translatedText = $translator->translate($english);

                    $labels[$lang] = trim($translatedText) !== ''
                        ? $translatedText
                        : $english;
                } catch (\Exception $e) {

                    \Log::error(
                        "Answer {$answer->id} | {$lang} => "
                            . $e->getMessage()
                    );
                }
            }

            $answer->update([
                'label' => $labels
            ]);
        }

        return back()->with(
            'success',
            'Missing translations completed successfully.'
        );
    }
}
