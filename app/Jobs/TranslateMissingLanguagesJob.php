<?php

namespace App\Jobs;

use App\Models\Language;
use App\Models\Question;
use App\Models\JobProgress;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Stichoza\GoogleTranslate\GoogleTranslate;

class TranslateMissingLanguagesJob implements ShouldQueue
{
    use Dispatchable,
        InteractsWithQueue,
        Queueable,
        SerializesModels;

    public $timeout = 7200;
    public $tries = 3;
    public $maxExceptions = 3;

    protected array $translators = [];

    public function handle()
    {
        $languages = Language::query()
            ->where('is_active', 1)
            ->where('code', '!=', 'en')
            ->get();

        if ($languages->isEmpty()) {
            return;
        }

        $total = Question::count();

        $progress = JobProgress::updateOrCreate(
            ['type' => 'translation'],
            [
                'current' => 0,
                'total' => $total,
                'percentage' => 0,
                'status' => 'running'
            ]
        );

        $processed = 0;

        Question::with('answers')
            ->chunkById(50, function ($questions) use (
                $languages,
                &$processed,
                $total,
                $progress
            ) {

                foreach ($questions as $question) {

                    $dirty = false;

                    foreach ($languages as $language) {

                        $code = $language->code;

                        /*
                        |--------------------------------------------------------------------------
                        | Title
                        |--------------------------------------------------------------------------
                        */
                        $title = is_array($question->title)
                            ? $question->title
                            : [];

                        if (
                            !isset($title[$code]) &&
                            !empty($title['en'])
                        ) {
                            $title[$code] = $this->translateText(
                                $title['en'],
                                $code
                            );

                            $question->title = $title;
                            $dirty = true;
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | City AKA
                        |--------------------------------------------------------------------------
                        */
                        $city_aka = is_array($question->city_aka)
                            ? $question->city_aka
                            : [];

                        if (
                            !isset($city_aka[$code]) &&
                            !empty($city_aka['en'])
                        ) {
                            $city_aka[$code] = $this->translateText(
                                $city_aka['en'],
                                $code
                            );

                            $question->city_aka = $city_aka;
                            $dirty = true;
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Trivia Array
                        |--------------------------------------------------------------------------
                        */
                        $trivia = is_array($question->trivia)
                            ? $question->trivia
                            : [];

                        if (
                            !isset($trivia[$code]) &&
                            !empty($trivia['en'])
                        ) {

                            $translatedTrivia = [];

                            foreach (
                                (array) ($trivia['en'] ?? [])
                                as $item
                            ) {
                                $translatedTrivia[] =
                                    $this->translateText(
                                        $item,
                                        $code
                                    );
                            }

                            $trivia[$code] =
                                $translatedTrivia;

                            $question->trivia =
                                $trivia;

                            $dirty = true;
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Question Type Array
                        |--------------------------------------------------------------------------
                        */
                        $questionType = is_array($question->question_type)
                            ? $question->question_type
                            : [];

                        if (
                            !isset($questionType[$code]) &&
                            !empty($questionType['en'])
                        ) {

                            $translatedTypes = [];

                            foreach (
                                (array) ($questionType['en'] ?? [])
                                as $item
                            ) {
                                $translatedTypes[] =
                                    $this->translateText(
                                        $item,
                                        $code
                                    );
                            }

                            $questionType[$code] =
                                $translatedTypes;

                            $question->question_type =
                                $questionType;

                            $dirty = true;
                        }
                    }

                    if ($dirty) {
                        $question->save();
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Answers Translation
                    |--------------------------------------------------------------------------
                    */

                    foreach ($question->answers as $answer) {

                        $labels = is_array($answer->label)
                            ? $answer->label
                            : [];

                        $answerDirty = false;

                        foreach (
                            $languages as $language
                        ) {

                            $code =
                                $language->code;

                            if (
                                !isset($labels[$code]) &&
                                !empty($labels['en'])
                            ) {

                                $labels[$code] =
                                    $this->translateText(
                                        $labels['en'],
                                        $code
                                    );

                                $answerDirty = true;
                            }
                        }

                        if ($answerDirty) {

                            $answer->label =
                                $labels;

                            $answer->save();
                        }
                    }

                    $processed++;

                    // $progress->update([
                    //     'current' => $processed,
                    //     'percentage' => round(
                    //         ($processed / max($total, 1)) * 100
                    //     )
                    // ]);

                    if (
                        $processed % 10 === 0 ||
                        $processed === $total
                    ) {

                        $progress->update([
                            'current' => $processed,
                            'percentage' => round(
                                ($processed / max($total, 1)) * 100
                            )
                        ]);
                    }
                }
            });

        $progress->update([
            'current' => $total,
            'percentage' => 100,
            'status' => 'completed'
        ]);
    }

    public function failed(
        \Throwable $exception
    ): void {

        JobProgress::updateOrCreate(
            ['type' => 'translation'],
            [
                'status' => 'failed'
            ]
        );

        \Log::error(
            'Translation Job Failed',
            [
                'message' => $exception->getMessage()
            ]
        );
    }

    /**
     * Translate text with cache
     */
    private function translateText(
        string $text,
        string $language
    ): string {

        $text = trim($text);

        if ($text === '') {
            return '';
        }

        $cacheKey = 'translation_' .
            md5($language . '_' . $text);

        $cached = Cache::get($cacheKey);

        if ($cached !== null) {
            return $cached;
        }

        try {

            if (
                !isset(
                    $this->translators[$language]
                )
            ) {

                $translator =
                    new GoogleTranslate();

                $translator->setSource('en');
                $translator->setTarget($language);

                $this->translators[$language] =
                    $translator;
            }

            $translated =
                $this->translators[$language]
                ->translate($text);

            Cache::forever(
                $cacheKey,
                $translated
            );

            return $translated;
        } catch (\Throwable $e) {

            \Log::error(
                'Translation Error',
                [
                    'language' => $language,
                    'text' => $text,
                    'message' => $e->getMessage()
                ]
            );

            return $text;
        }
    }
}
