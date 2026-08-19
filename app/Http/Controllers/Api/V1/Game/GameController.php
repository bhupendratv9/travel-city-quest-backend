<?php

namespace App\Http\Controllers\Api\V1\Game;

use App\Events\GameAnswerUpdated;
use App\Events\GameStarted;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\City;
use App\Models\Game;
use App\Models\GameQuestionProgress;
use App\Models\Page;
use App\Models\Question;
use App\Models\QuestionAnswer;
use App\Models\UserBadge;
use App\Models\UserGameStat;
use App\Models\UserTravelFeedback;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Services\GameHelperService;

class GameController extends Controller
{
    protected GameHelperService $gameHelper;

    public function __construct(
        GameHelperService $gameHelper
    ) {
        $this->gameHelper = $gameHelper;
    }
    /*
    |--------------------------------------------------------------------------
    | START GAME
    |--------------------------------------------------------------------------
    */
    public function startGame(Request $request)
    {

        //      dd([
        //     'auth_check' => auth()->check(),
        //     'user_id' => auth()->id(),
        //     'user' => auth()->user(),
        // ]);
        $lang = $request->lang ?? app()->getLocale();

        $user = auth()->user();

        // if ($user) {

        //     $alreadyPlayedToday = Game::where('user_id', $user->id)
        //         ->where('status', 'completed')
        //         ->whereDate('created_at', today())
        //         ->exists();

        //     if ($alreadyPlayedToday) {
        //         return ApiResponse::error('You already played today\'s game');
        //     }
        // }

        $canPlay = $this->canPlayToday($user);

        if ($canPlay !== true) {
            return $canPlay;
        }

        $questions = Question::query()
            ->with(['answers:id,question_id,label,image_url,is_correct'])
            ->select(['id', 'title', 'city_aka', 'trivia', 'city', 'question_type'])
            ->where('status', 1)
            ->whereDate('display_date', Carbon::today())
            ->inRandomOrder()
            ->limit(4)
            ->get();

        if ($questions->isEmpty()) {
            return ApiResponse::error('No questions available today');
        }
        // if (!Auth::check()) {
        //     return ApiResponse::unauthorized('Please login first');
        // }

        // dd($user?->id);
        $userType = 'guest';

        if ($user) {
            $userType = $user->type;
        }

        $game = Game::create([
            'user_id' => $user?->id,
            'user_type' => $userType,
            'game_uuid' => Str::uuid(),
            'question_ids' => $questions->pluck('id')->toArray(),
            'current_index' => 0,
            'score' => 0,
            'bonus_score' => 0,
            'final_score' => 0,
            'status' => 'active',
        ]);

        broadcast(new GameStarted(
            $game->game_uuid,
            $this->formatQuestion($questions->first(), $lang)
        ));

        return ApiResponse::success('Game started successfully', [
            'game_id' => $game->game_uuid,
            'score' => $game->score,
            'bonus_score' => $game->bonus_score,
            'final_score' => $game->final_score,
            'current_index' => $game->current_index,
            'current_question' => $game->current_index + 1,
            'total_questions' => $questions->count(),
            'question' => $this->formatQuestion($questions->first(), $lang),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CLICK ANSWER
    |--------------------------------------------------------------------------
    */
    public function clickAnswer(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'game_id' => ['required', 'exists:games,game_uuid'],
            'question_id' => ['required', 'exists:questions,id'],
            'answer_id' => ['required', 'exists:question_answers,id'],
        ]);

        $lang = $request->lang ?? app()->getLocale() ?? 'en';

        $user = auth()->user();

        $canPlay = $this->canPlayToday($user);

        if ($canPlay !== true) {
            return $canPlay;
        }

        return DB::transaction(function () use ($request, $lang) {

            $game = Game::query()
                ->lockForUpdate()
                ->where('game_uuid', $request->game_id)
                ->firstOrFail();

            // $currentQuestionId = $game->question_ids[$game->current_index] ?? null;

            // $isValidGame = Question::where('id', $currentQuestionId)
            //     ->whereDate('display_date', $game->created_at->toDateString())
            //     ->exists();

            // if (!$isValidGame) {
            //     return ApiResponse::error('Game already expired');
            // }

            if ($game->status === 'completed') {
                return ApiResponse::error('Game already completed');
            }


            /*
            |--------------------------------------------------------------------------
            | AUTH USER ATTACH
            |--------------------------------------------------------------------------
            */
            if ($game->user_id && auth()->check()) {

                if ($game->user_id !== auth()->id()) {
                    return ApiResponse::error('Unauthorized game access');
                }
            }

            if (!$game->user_id && auth()->check()) {

                $game->update([
                    'user_id' => auth()->id(),
                    'user_type' => auth()->user()->google_access_token
                        ? 'google'
                        : 'guest',
                ]);
            }

            $answer = QuestionAnswer::query()
                ->select(['id', 'question_id', 'is_correct'])
                ->findOrFail($request->answer_id);

            if ($answer->question_id != $request->question_id) {
                return ApiResponse::error('Invalid answer');
            }

            /*
            |--------------------------------------------------------------------------
            | QUESTION PROGRESS
            |--------------------------------------------------------------------------
            */
            $progress = GameQuestionProgress::query()
                ->where('game_id', $game->id)
                ->where('question_id', $request->question_id)
                ->lockForUpdate()
                ->first();

            if (!$progress) {

                $progress = GameQuestionProgress::create([
                    'game_id' => $game->id,
                    'question_id' => $request->question_id,
                    'correct_answer_ids' => [],
                    'correct_found' => 0,
                    'wrong_attempts' => 0,
                    'completed' => false,
                ]);
            }

            if ($progress->completed) {
                return ApiResponse::error('Question already completed');
            }

            $correctIds = $progress->correct_answer_ids ?? [];

            /*
            |--------------------------------------------------------------------------
            | DUPLICATE CLICK
            |--------------------------------------------------------------------------
            */
            if (in_array($answer->id, $correctIds)) {

                DB::table('game_answer_logs')->insert([
                    'game_id' => $game->id,
                    'question_id' => $request->question_id,
                    'answer_id' => $answer->id,
                    'is_correct' => $answer->is_correct,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return ApiResponse::success('Already selected', [
                    'is_correct' => true,
                    'already_selected' => true,
                    'correct_found' => $progress->correct_found,
                    'wrong_attempts' => $progress->wrong_attempts,
                    'question_completed' => false,
                    'total_score' => $game->score,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | WRONG ANSWER
            |--------------------------------------------------------------------------
            */
            if (!$answer->is_correct) {

                $progress->increment('wrong_attempts');

                $progressFresh = $progress->fresh();

                DB::table('game_answer_logs')->insert([
                    'game_id' => $game->id,
                    'question_id' => $request->question_id,
                    'answer_id' => $answer->id,
                    'is_correct' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                broadcast(new GameAnswerUpdated(
                    $game->game_uuid,
                    [
                        'type' => 'wrong',
                        'question_id' => $request->question_id,
                        'correct_found' => $progressFresh->correct_found,
                        'wrong_attempts' => $progressFresh->wrong_attempts,
                        'total_score' => $game->score,
                    ]
                ));

                return ApiResponse::success('Wrong answer', [
                    'is_correct' => false,
                    'question_completed' => false,
                    'correct_found' => $progressFresh->correct_found,
                    'wrong_attempts' => $progressFresh->wrong_attempts,
                    'total_score' => $game->score,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | CORRECT ANSWER
            |--------------------------------------------------------------------------
            */
            $correctIds[] = $answer->id;

            $progress->update([
                'correct_answer_ids' => $correctIds,
                'correct_found' => count($correctIds),
            ]);

            $progressFresh = $progress->fresh();

            DB::table('game_answer_logs')->insert([
                'game_id' => $game->id,
                'question_id' => $request->question_id,
                'answer_id' => $answer->id,
                'is_correct' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            broadcast(new GameAnswerUpdated(
                $game->game_uuid,
                [
                    'type' => 'correct',
                    'question_id' => $request->question_id,
                    'correct_found' => $progressFresh->correct_found,
                    'wrong_attempts' => $progressFresh->wrong_attempts,
                    'total_score' => $game->score,
                ]
            ));

            /*
            |--------------------------------------------------------------------------
            | QUESTION NOT COMPLETED YET
            |--------------------------------------------------------------------------
            */
            if ($progressFresh->correct_found < 4) {

                return ApiResponse::success('Correct answer', [
                    'is_correct' => true,
                    'question_completed' => false,
                    'correct_found' => $progressFresh->correct_found,
                    'wrong_attempts' => $progressFresh->wrong_attempts,
                    'total_score' => $game->score,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | QUESTION COMPLETED
            |--------------------------------------------------------------------------
            */
            $currentQuestion = Question::query()->with('answers')->findOrFail($request->question_id);

            $page = Page::where('page_slug', 'feedback_question_page')->first();

            $feedbackConfig = $page->page_data['feedback_question'] ?? [];

            $travelFeedback = null;

            if (!empty($feedbackConfig)) {

                $cityName = $currentQuestion->city[$lang] ?? '';

                $visitedQuestion = $feedbackConfig['visited_question']['question_1'][$lang] ?? null;

                if ($visitedQuestion) {
                    $visitedQuestion = str_replace(
                        ['{city}', '{शहर}', '{শহর}', '{நகருக்கு}'],
                        $cityName,
                        $visitedQuestion
                    );
                }

                $travelFeedback = [
                    'show' => true,

                    'visited_question' => [
                        'question' => $visitedQuestion,

                        'buttons' => [
                            [
                                'key' => 'yes',
                                'label' => $feedbackConfig['visited_question']['button']['button_1'][$lang] ?? null,
                            ],
                            [
                                'key' => 'no',
                                'label' => $feedbackConfig['visited_question']['button']['button_2'][$lang] ?? null,
                            ],
                        ],
                    ],

                    // If visited_before = yes
                    'visit_again_question' => [
                        'show_on' => 'yes',

                        'question' => $feedbackConfig['visit_again_question']['question_1'][$lang] ?? null,

                        'buttons' => [
                            [
                                'key' => 'yes',
                                'label' => $feedbackConfig['visit_again_question']['button']['button_1'][$lang] ?? null,
                            ],
                            [
                                'key' => 'maybe',
                                'label' => $feedbackConfig['visit_again_question']['button']['button_2'][$lang] ?? null,
                            ],
                        ],
                    ],

                    // If visited_before = no
                    'visit_question' => [
                        'show_on' => 'no',

                        'question' => $feedbackConfig['visit_question']['question_1'][$lang] ?? null,

                        'buttons' => [
                            [
                                'key' => 'yes',
                                'label' => $feedbackConfig['visit_question']['button']['button_1'][$lang] ?? null,
                            ],
                            [
                                'key' => 'no',
                                'label' => $feedbackConfig['visit_question']['button']['button_2'][$lang] ?? null,
                            ],
                        ],
                    ],
                ];
            }

            $questionScore = $this->gameHelper->calculateQuestionScore(
                $progress->wrong_attempts
            );

            $game->increment('score', $questionScore);

            $progress->update([
                'completed' => true
            ]);

            $questionIds = $game->question_ids;

            $nextIndex = $game->current_index + 1;

            /*
            |--------------------------------------------------------------------------
            | GAME COMPLETED
            |--------------------------------------------------------------------------
            */
            if ($nextIndex >= count($questionIds)) {

                $game->current_index = $nextIndex;
                $game->status = 'completed';
                $game->save();

                // Get complete game response
                $completeResponse = $this->completeGame($game);

                // Extract response data
                $completeData = $completeResponse->getData(true);



                return ApiResponse::success('Question completed', [

                    'is_correct' => true,

                    'question_completed' => true,

                    'question_score' => $questionScore,

                    'total_score' => $game->fresh()->score,

                    'correct_found' => $progressFresh->correct_found,

                    'wrong_attempts' => $progress->wrong_attempts,

                    'current_question' => $game->current_index + 1,

                    'total_questions' => count($game->question_ids),

                    'remaining_questions' => max(
                        0,
                        count($game->question_ids) - ($game->current_index + 1)
                    ),

                    'result_screen' => [

                        'question_id' => $currentQuestion->id,

                        'title' => $currentQuestion->title[$lang] ?? null,

                        'city_aka' => $currentQuestion->city_aka[$lang] ?? null,

                        'city' => $currentQuestion->city[$lang] ?? null,

                        'state' => $currentQuestion->state[$lang] ?? null,

                        'trivia' => $currentQuestion->trivia[$lang] ?? [],

                        'score' => $questionScore,

                        'score_display' => $questionScore . '/50',

                        'correct_answers' => $this->gameHelper->getCorrectAnswers(
                            $currentQuestion,
                            $lang
                        ),

                        'wrong_answers' => $this->gameHelper->getWrongAnswers(
                            $currentQuestion,
                            $game,
                            $lang
                        ),

                        'wrong_attempts' => $progress->wrong_attempts,

                        'summary' => [

                            'correct_picks' => $progressFresh->correct_found,

                            'missed_picks' => max(
                                0,
                                count($currentQuestion->answers)
                                    - $progressFresh->correct_found
                            ),
                        ],

                        'travel_feedback' => $travelFeedback,
                    ],

                    // Merge complete game response
                    'game_completed' => $completeData['data']['game_completed'] ?? true,

                    'score_board' => $completeData['data']['score_board'] ?? null,

                    'stats' => $completeData['data']['stats'] ?? null,

                    'journey' => $completeData['data']['journey'] ?? [],

                    'bonuses' => $completeData['data']['bonuses'] ?? [],
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | NEXT QUESTION
            |--------------------------------------------------------------------------
            */
            $game->update([
                'current_index' => $nextIndex
            ]);

            $nextQuestion = Question::query()
                ->with(['answers:id,question_id,label,image_url'])
                ->findOrFail($questionIds[$nextIndex]);

            broadcast(new GameAnswerUpdated(
                $game->game_uuid,
                [
                    'type' => 'question_completed',
                    'question_score' => $questionScore,
                    'total_score' => $game->fresh()->score,
                    'next_question' => $this->formatQuestion($nextQuestion, $lang),
                ]
            ));

            return ApiResponse::success('Question completed', [

                'is_correct' => true,

                'question_completed' => true,

                'question_score' => $questionScore,

                'total_score' => $game->fresh()->score,

                'correct_found' => $progressFresh->correct_found,

                'wrong_attempts' => $progress->wrong_attempts,

                'current_question' => $game->current_index + 1,

                'total_questions' => count($game->question_ids),

                'remaining_questions' => max(
                    0,
                    count($game->question_ids) - ($game->current_index + 1)
                ),

                'result_screen' => [

                    'question_id' => $currentQuestion->id,

                    'title' => $currentQuestion->title[$lang] ?? null,

                    'city_aka' => $currentQuestion->city_aka[$lang] ?? null,

                    'city' => $currentQuestion->city[$lang] ?? null,

                    'state' => $currentQuestion->state[$lang] ?? null,

                    'trivia' => $currentQuestion->trivia[$lang] ?? [],

                    'score' => $questionScore,

                    'score_display' => $questionScore . '/50',

                    // 'total_score' => $game->fresh()->score,

                    'correct_answers' => $this->gameHelper->getCorrectAnswers(
                        $currentQuestion,
                        $lang
                    ),

                    'wrong_answers' => $this->gameHelper->getWrongAnswers(
                        $currentQuestion,
                        $game,
                        $lang
                    ),

                    'wrong_attempts' => $progress->wrong_attempts,

                    'summary' => [

                        'correct_picks' => $progressFresh->correct_found,

                        'missed_picks' => max(
                            0,
                            count($currentQuestion->answers)
                                - $progressFresh->correct_found
                        ),
                    ],

                    'travel_feedback' => $travelFeedback,
                ]
            ]);
        });
    }

    public function saveTravelFeedback(Request $request)
    {
        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'game_id' => 'required|exists:games,game_uuid',
            'visited' => 'nullable|in:yes,no',
            'visit_again' => 'nullable|in:yes,maybe',
            'would_like_to_visit' => 'nullable|in:yes,no',
        ]);

        $question = Question::select('id', 'city_id')
            ->findOrFail($request->question_id);

        $city = City::select('id', 'city_name', 'state_name')
            ->find($question->city_id);

        $data = [
            'city_id' => $city?->id,
            'city_name' => $city?->city_name,
            'state_name' => $city?->state_name,
        ];

        if ($request->has('visited')) {
            $data['visited_before'] = $request->visited;
        }

        if ($request->has('visit_again')) {
            $data['visit_again'] = $request->visit_again;
        }

        if ($request->has('would_like_to_visit')) {
            $data['would_like_to_visit'] = $request->would_like_to_visit;
        }

        $game = Game::where('game_uuid', $request->game_id)->firstOrFail();

        $existingFeedback = UserTravelFeedback::where('game_id', $game->id)->first();

        if ($existingFeedback) {
            $existingFeedback->update([
                'user_id' => auth()->id(),
            ]);
        }

        UserTravelFeedback::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'question_id' => $question->id,
                'game_id' => $game->id,
            ],
            $data
        );

        return ApiResponse::success('Feedback saved successfully');
    }


    /*
    |--------------------------------------------------------------------------
    | NEXT QUESTION
    |--------------------------------------------------------------------------
    */
    // public function nextQuestion(Request $request)
    // {
    //     $request->validate([
    //         'game_id' => ['required', 'exists:games,game_uuid'],
    //     ]);

    //     $lang = $request->lang ?? 'en';

    //     $game = Game::where('game_uuid', $request->game_id)->firstOrFail();

    //     if ($game->status === 'completed') {
    //         return ApiResponse::error('Game already completed');
    //     }

    //     if ($game->user_id && auth()->check()) {

    //         if ($game->user_id !== auth()->id()) {
    //             return ApiResponse::error('Unauthorized game access');
    //         }
    //     }

    //     $questionIds = $game->question_ids ?? [];

    //     $currentIndex = $game->current_index;

    //     if (!isset($questionIds[$currentIndex])) {
    //         return ApiResponse::error('No more questions');
    //     }

    //     $question = Question::with([
    //         'answers:id,question_id,label,image_url'
    //     ])->findOrFail($questionIds[$currentIndex]);

    //     return ApiResponse::success('Next question fetched', [

    //         'game_id' => $game->game_uuid,

    //         'current_index' => $currentIndex,

    //         'question' => $this->formatQuestion($question, $lang),
    //     ]);
    // }

    public function nextQuestion(Request $request)
    {
        $request->validate([
            'game_id' => ['required', 'exists:games,game_uuid'],
        ]);

        $lang = $request->lang ?? 'en';

        $user = auth()->user();

        $canPlay = $this->canPlayToday($user);

        if ($canPlay !== true) {
            return $canPlay;
        }

        $game = Game::where('game_uuid', $request->game_id)->firstOrFail();

        $questionIds = $game->question_ids ?? [];
        $currentIndex = (int) $game->current_index;

        // if ($currentIndex > 0) {

        //     $previousQuestionId = $questionIds[$currentIndex - 1];

        //     $feedbackSubmitted = UserTravelFeedback::where('game_id', $game->id)
        //         ->where('question_id', $previousQuestionId)
        //         ->exists();

        //     if (!$feedbackSubmitted) {
        //         return ApiResponse::error(
        //             'Please submit travel feedback for the previous question before continuing.'
        //         );
        //     }
        // }


        if (!isset($questionIds[$currentIndex])) {

            // Update game status
            if ($game->status !== 'completed') {
                $game->status = 'completed';
                $game->save();
            }

            return ApiResponse::error('No questions available');
        }

        /*
    |--------------------------------------------------------------------------
    | Restrict guest users after 1 questions
    |--------------------------------------------------------------------------
    */
        if (
            !auth()->check() &&
            $currentIndex >= 1
        ) {
            return ApiResponse::error('Please login to continue playing');
        }

        /*
    |--------------------------------------------------------------------------
    | Prevent another logged in user from accessing game
    |--------------------------------------------------------------------------
    */
        if ($game->user_id && auth()->check()) {

            if ($game->user_id !== auth()->id()) {
                return ApiResponse::error('Unauthorized game access');
            }
        }

        $question = Question::with([
            'answers:id,question_id,label,image_url'
        ])->findOrFail($questionIds[$currentIndex]);

        $totalQuestions = count($questionIds);

        $remainingQuestions = max($totalQuestions - ($currentIndex + 1), 0);

        return ApiResponse::success('Next question fetched', [

            'game_id' => $game->game_uuid,

            'current_question' => $currentIndex + 1,

            'remaining_questions' => $remainingQuestions,

            'total_questions' => $totalQuestions,

            'question' => $this->formatQuestion($question, $lang),
        ]);
    }

    public function resultGame(Request $request)
    {
        $gameId = $request->game_id;

        $game = Game::where('game_uuid', $gameId)->first();

        if (!$game) {
            return ApiResponse::error('Game not found');
        }

        return $this->completeGame($game);
    }

    // public function resultGame(Request $request)
    // {
    //     $gameId = $request->game_id;

    //     $game = Game::where('game_uuid', $gameId)->first();

    //     if (!$game) {
    //         return ApiResponse::error('Game not found');
    //     }

    //     try {
    //         return $this->completeGame($game);
    //     } catch (\Illuminate\Database\QueryException $e) {

    //         if (($e->errorInfo[1] ?? null) == 1062) {
    //             return ApiResponse::success(
    //                 'Game completed',
    //                 []
    //             );
    //         }

    //         throw $e;
    //     }
    // }

    /*
    |--------------------------------------------------------------------------
    | COMPLETE GAME
    |--------------------------------------------------------------------------
    */
    // private function completeGame($game)
    // {
    //     $user = auth()->user();

    //     // $canPlay = $this->canPlayToday($user);

    //     // if ($canPlay !== true) {
    //     //     return $canPlay;
    //     // }
    //     // dd($user?->id);
    //     $userType = 'guest';

    //     if ($user) {
    //         $userType = $user->type;
    //     }
    //     // $bonusData = $this->calculateBonuses($game);
    //     $bonusData = $this->gameHelper->calculateBonuses($game);

    //     $game->update([
    //         'user_id' => $user?->id,
    //         'user_type' => $userType,
    //         'bonus_score' => $bonusData['bonus_score'],
    //         'final_score' => $game->score,
    //         // 'final_score' => $game->score + $bonusData['bonus_score'],
    //         'status' => 'completed',
    //     ]);

    //     $userId = $game->user_id;

    //     $stats = null;

    //     if ($userId) {

    //         $stats = UserGameStat::where(
    //             'user_id',
    //             $userId
    //         )->first();
    //     }

    //     $totalQuestions = count($game->question_ids ?? []);

    //     $wrongAttempts = GameQuestionProgress::where(
    //         'game_id',
    //         $game->id
    //     )->sum('wrong_attempts');

    //     $correctAnswers = GameQuestionProgress::where(
    //         'game_id',
    //         $game->id
    //     )->sum('correct_found');

    //     $accuracy = ($correctAnswers + $wrongAttempts) > 0
    //         ? round(
    //             ($correctAnswers / ($correctAnswers + $wrongAttempts)) * 100
    //         )
    //         : 0;

    //     $journey = Question::query()
    //         ->whereIn('id', $game->question_ids ?? [])
    //         ->with([
    //             'answers:id,question_id,image_url,is_correct'
    //         ])
    //         ->select('id', 'city')
    //         ->get()
    //         ->map(function ($q) use ($game) {

    //             $progress = GameQuestionProgress::where(
    //                 'game_id',
    //                 $game->id
    //             )->where(
    //                 'question_id',
    //                 $q->id
    //             )->first();

    //             $questionScore = $progress
    //                 ? $this->gameHelper->calculateQuestionScore(
    //                     $progress->wrong_attempts
    //                 )
    //                 : 0;

    //             $correctAnswer = $q->answers
    //                 ->where('is_correct', 1)
    //                 ->first();

    //             return [

    //                 'question_id' => $q->id,

    //                 'city' => $q->city['en'] ?? null,

    //                 'score' => $questionScore,

    //                 'score_display' => $questionScore . '/50',

    //                 'max_score' => 50,

    //                 'wrong_attempts' => $progress?->wrong_attempts ?? 0,

    //                 'correct_answer_image' => $correctAnswer?->image_url,
    //             ];
    //         });

    //     return ApiResponse::success('Game completed', [

    //         'game_completed' => true,

    //         'score' => $game->score,

    //         // 'bonus_score' => $bonusData['bonus_score'],

    //         // 'final_score' => $game->score + $bonusData['bonus_score'],

    //         'final_score' => $game->score,
    //         'score_board' => [
    //             // 'total_score' => $game->score + $bonusData['bonus_score'],
    //             'total_score' => $game->score,
    //             'max_score' => $totalQuestions * 50,
    //             'display' => ($game->score)
    //                 . '/'
    //                 . ($totalQuestions * 50),
    //         ],

    //         'stats' => [

    //             'accuracy' => $accuracy . '%',

    //             'rank_earned' => $this->gameHelper->getRank($stats);,

    //             'wrong_picks' => $wrongAttempts,
    //         ],

    //         'journey' => $journey,

    //         'bonuses' => $bonusData['bonuses'],
    //     ]);
    // }

    private function completeGame($game)
    {
        return ApiResponse::success(
            'Game completed',
            $this->gameHelper->completeGame($game)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */
    // private function getCorrectAnswers($question, $lang = 'en')
    // {
    //     return $question->answers
    //         ->where('is_correct', 1)
    //         ->map(function ($a) use ($lang) {

    //             return [
    //                 'id' => $a->id,
    //                 'label' => $a->label[$lang]
    //                     ?? $a->label['en']
    //                     ?? null,
    //                 'image_url' => $a->image_url,
    //             ];
    //         })
    //         ->values();
    // }

    // private function getWrongAnswers($question, $game, $lang = 'en')
    // {
    //     $pickedWrongIds = DB::table('game_answer_logs')
    //         ->where('game_id', $game->id)
    //         ->where('question_id', $question->id)
    //         ->where('is_correct', 0)
    //         ->pluck('answer_id')
    //         ->toArray();

    //     return $question->answers
    //         ->whereIn('id', $pickedWrongIds)
    //         ->map(function ($a) use ($lang) {

    //             return [
    //                 'id' => $a->id,
    //                 'label' => $a->label[$lang]
    //                     ?? $a->label['en']
    //                     ?? null,
    //                 'image_url' => $a->image_url,
    //             ];
    //         })
    //         ->values();
    // }

    private function getRank($stats)
    {
        $score = $stats?->average_score ?? 0;

        $badge = Badge::query()
            ->where('status', 1)
            ->where('min_points', '<=', $score)
            ->where('max_points', '>=', $score)
            ->first();

        if (!$badge) {
            return null;
        }

        return [
            'id' => $badge->id,
            'name' => $badge->name,
            'tier' => $badge->tier,
            'icon' => $badge->icon
                ? asset(str_replace('storage/', '', $badge->icon))
                : null,
            'min_points' => $badge->min_points,
            'max_points' => $badge->max_points,
        ];
    }

    // private function calculateQuestionScore($wrongAttempts)
    // {
    //     return match (true) {
    //         $wrongAttempts === 0 => 50,
    //         $wrongAttempts === 1 => 40,
    //         $wrongAttempts === 2 => 30,
    //         $wrongAttempts === 3 => 20,
    //         default => 10,
    //     };
    // }

    // private function calculateBonuses($game)
    // {
    //     $user = auth()->user();

    //     if (!$user) {

    //         return [
    //             'bonus_score' => 0,
    //             'bonuses' => []
    //         ];
    //     }

    //     $stats = UserGameStat::firstOrCreate([
    //         'user_id' => $user->id
    //     ]);

    //     $bonus = 0;

    //     $bonuses = [];

    //     if ($stats->sessions_played == 0) {

    //         $bonus += 20;

    //         $bonuses['first_play_bonus'] = 20;
    //     }

    //     $perfectSession = GameQuestionProgress::where(
    //         'game_id',
    //         $game->id
    //     )->where(
    //         'wrong_attempts',
    //         '>',
    //         0
    //     )->doesntExist();

    //     if ($perfectSession) {

    //         $bonus += 25;

    //         $bonuses['perfect_session'] = 25;
    //     }

    //     if (
    //         $stats->last_played_at &&
    //         Carbon::parse($stats->last_played_at)->isYesterday()
    //     ) {

    //         $stats->increment('current_streak');
    //     } else {

    //         $stats->current_streak = 1;
    //     }

    //     if ($stats->current_streak >= 3) {

    //         $bonus += 10;

    //         $bonuses['streak_bonus'] = 10;
    //     }

    //     if ($stats->current_streak == 7) {

    //         $bonus += 50;

    //         $bonuses['explorer_bonus'] = 50;
    //     }

    //     $perfectQuestions = GameQuestionProgress::where(
    //         'game_id',
    //         $game->id
    //     )->where(
    //         'wrong_attempts',
    //         0
    //     )->count();

    //     $stats->increment(
    //         'first_attempt_wins',
    //         $perfectQuestions
    //     );

    //     $stats->sessions_played += 1;

    //     $stats->total_points += ($game->score + $bonus);

    //     $stats->average_score = floor(
    //         $stats->total_points / $stats->sessions_played
    //     );

    //     $stats->highest_streak = max(
    //         $stats->highest_streak,
    //         $stats->current_streak
    //     );

    //     $stats->last_played_at = today();

    //     $stats->save();

    //     /*
    //     |--------------------------------------------------------------------------
    //     | USER BADGE UPDATE
    //     |--------------------------------------------------------------------------
    //     */
    //     $badge = Badge::query()
    //         ->where('status', 1)
    //         ->where('min_points', '<=', $stats->average_score)
    //         ->where('max_points', '>=', $stats->average_score)
    //         ->first();

    //     if ($badge) {

    //         UserBadge::updateOrCreate(
    //             [
    //                 'user_id' => $user->id,
    //                 'badge_id' => $badge->id,
    //             ],
    //             [
    //                 'is_current' => true,
    //                 'earned_at' => now(),
    //             ]
    //         );

    //         UserBadge::where('user_id', $user->id)
    //             ->where('badge_id', '!=', $badge->id)
    //             ->update([
    //                 'is_current' => false
    //             ]);
    //     }

    //     return [
    //         'bonus_score' => $bonus,
    //         'bonuses' => $bonuses
    //     ];
    // }

    /*
    |--------------------------------------------------------------------------
    | FORMAT QUESTION
    |--------------------------------------------------------------------------
    */
    private function formatQuestion($question, $lang = 'en')
    {
        $questionType = $question->question_type[$lang]
            ?? $question->question_type['en']
            ?? null;
        return [

            'id' => $question->id,

            'title' => $question->title[$lang]
                ?? $question->title['en']
                ?? null,

            'city_aka' => $question->city_aka[$lang]
                ?? $question->city_aka['en']
                ?? [],

            'trivia' => $question->trivia[$lang]
                ?? $question->trivia['en']
                ?? [],

            'city' => $question->city[$lang]
                ?? $question->city['en']
                ?? null,



            'question_type' => is_array($questionType)
                ? implode(', ', $questionType)
                : $questionType,

            'answers' => $question->answers()
                ->inRandomOrder()
                ->get()
                ->map(fn($a) => [

                    'id' => $a->id,

                    'label' => $a->label[$lang]
                        ?? $a->label['en']
                        ?? null,

                    'image_url' => $a->image_url,

                ])->values(),
        ];
    }

    // public function checkGame(Request $request)
    // {
    //     $request->validate([

    //         'game_id' => [
    //             'required',
    //             'exists:games,game_uuid'
    //         ],
    //     ]);



    //     $game = Game::query()

    //         ->where(
    //             'game_uuid',
    //             $request->game_id
    //         )

    //         ->firstOrFail();


    //     $questionIds =
    //         $game->question_ids ?? [];

    //     $totalQuestions =
    //         count($questionIds);



    //     $completedQuestions =
    //         GameQuestionProgress::query()

    //         ->where(
    //             'game_id',
    //             $game->id
    //         )

    //         ->where(
    //             'completed',
    //             true
    //         )

    //         ->count();



    //     $currentIndex =
    //         $game->current_index;


    //     $currentQuestion = null;



    //     if (
    //         $game->status !== 'completed' &&
    //         isset($questionIds[$currentIndex])
    //     ) {

    //         $questionId =
    //             $questionIds[$currentIndex];

    //         $question = Question::query()

    //             ->with([
    //                 'answers:id,question_id,label,image_url'
    //             ])

    //             ->select([
    //                 'id',
    //                 'title',
    //                 'trivia',
    //                 'city',
    //                 'question_type'
    //             ])

    //             ->find($questionId);

    //         if ($question) {

    //             $currentQuestion =
    //                 $this->formatQuestion(
    //                     $question
    //                 );
    //         }
    //     }

    //     // $currentQuestionId = $game->question_ids[$game->current_index] ?? null;

    //     // $isValidGame = Question::where('id', $currentQuestionId)
    //     //     ->whereDate('display_date', $game->created_at->toDateString())
    //     //     ->exists();

    //     // if (!$isValidGame) {
    //     //     return ApiResponse::error('Game already expired');
    //     // }

    //     $nextQuestionAvailable = false;

    //     $nextQuestionDate = null;

    //     if (
    //         in_array($game->status, ['active', 'completed'])
    //     ) {

    //         $nextQuestion = Question::query()

    //             ->whereDate(
    //                 'display_date',
    //                 '>',
    //                 today()
    //             )

    //             ->orderBy(
    //                 'display_date',
    //                 'asc'
    //             )

    //             ->first();

    //         if ($nextQuestion) {

    //             $nextQuestionAvailable = true;

    //             $nextQuestionDate =
    //                 \Carbon\Carbon::parse(
    //                     $nextQuestion->display_date
    //                 )->format('Y-m-d');
    //         }
    //     }



    //     return ApiResponse::success(
    //         'Game status fetched successfully',
    //         [

    //             'game_id' =>
    //             $game->game_uuid,

    //             'status' =>
    //             $game->status,

    //             'game_completed' =>
    //             $game->status === 'completed',

    //             // 'score' =>
    //             // $game->score,

    //             // 'bonus_score' =>
    //             // $game->bonus_score,

    //             // 'final_score' =>
    //             // $game->final_score,


    //             'total_questions' =>
    //             $totalQuestions,


    //             'questions_finished' =>
    //             $completedQuestions,

    //             // 'current_question_position' =>
    //             // $game->status === 'completed'
    //             //     ? $totalQuestions
    //             //     : ($currentIndex + 1),

    //             'remaining_questions' =>
    //             max(
    //                 0,
    //                 $totalQuestions -
    //                     $completedQuestions
    //             ),

    //             'next_game_available' =>
    //             $nextQuestionAvailable,

    //             'next_game_date' =>
    //             $nextQuestionDate,

    //             // 'current_question' =>
    //             // $currentQuestion,
    //         ]
    //     );
    // }

    public function checkGame(Request $request)
    {
        $request->validate([
            'game_id' => [
                'required',
                'exists:games,game_uuid'
            ],
        ]);

        $game = Game::query()
            ->where('game_uuid', $request->game_id)
            ->firstOrFail();

        $isExpired = $game->created_at->toDateString() !== today()->toDateString();

        $nextQuestionAvailable = false;
        $nextQuestionDate = null;

        if ($game->status === 'completed' || $isExpired) {

            $nextQuestion = Question::query()
                ->whereDate('display_date', '>', today())
                ->orderBy('display_date', 'asc')
                ->first();

            if ($nextQuestion) {
                $nextQuestionAvailable = true;
                $nextQuestionDate = \Carbon\Carbon::parse(
                    $nextQuestion->display_date
                )->format('Y-m-d');
            }
        }

        $questionIds = $game->question_ids ?? [];
        $currentIndex = $game->current_index;

        // $feedbackAdded = true;

        // if ($currentIndex > 0 && isset($questionIds[$currentIndex - 1])) {

        //     $previousQuestionId = $questionIds[$currentIndex - 1];

        //     $feedbackAdded = UserTravelFeedback::query()
        //         ->where('game_id', $game->id)
        //         ->where('question_id', $previousQuestionId)
        //         ->exists();
        // }

        // If game expired
        if ($isExpired) {
            return ApiResponse::success(
                'Game expired',
                [
                    'game_id' => $game->game_uuid,
                    'status' => $game->status,
                    'is_expired' => true,
                    'game_completed' => false,

                    'next_game_available' => $nextQuestionAvailable,
                    'next_game_date' => $nextQuestionDate,
                ]
            );
        }

        $totalQuestions = count($questionIds);

        $completedQuestions = GameQuestionProgress::query()
            ->where('game_id', $game->id)
            ->where('completed', true)
            ->count();

        return ApiResponse::success(
            'Game status fetched successfully',
            [
                'game_id' => $game->game_uuid,
                'status' => $game->status,
                'is_expired' => false,
                'game_completed' => $game->status === 'completed',
                'total_questions' => $totalQuestions,
                'questions_finished' => $completedQuestions,
                'remaining_questions' => max(
                    0,
                    $totalQuestions - $completedQuestions
                ),

                // 'feedback_added' => $feedbackAdded,

                'next_game_available' => $game->status === 'completed'
                    ? $nextQuestionAvailable
                    : false,

                'next_game_date' => $game->status === 'completed'
                    ? $nextQuestionDate
                    : null,
            ]
        );
    }

    private function canPlayToday($user)
    {
        if (!$user) {
            return true;
        }

        $alreadyPlayedToday = Game::where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereDate('created_at', today())
            ->exists();

        if ($alreadyPlayedToday) {

            $nextQuestionsAvailableDate = now()
                ->addDay()
                ->startOfDay()
                ->format('Y-m-d');

            return ApiResponse::success(
                'You already played for the day',
                [
                    'next_questions_available_date' => $nextQuestionsAvailableDate,
                ]
            );
        }

        return true;
    }

    public function questionStatus(Request $request)
    {
        $request->validate([
            'game_id' => [
                'required',
                'exists:games,game_uuid',
            ],
            'question_id' => [
                'required',
                'exists:questions,id',
            ],
            'lang' => [
                'nullable',
                'string',
            ],
        ]);

        $lang = $request->lang ?? 'en';


        $game = Game::query()
            ->where('game_uuid', $request->game_id)
            ->firstOrFail();


        $question = Question::query()
            ->with([
                'answers:id,question_id,label,image_url,is_correct'
            ])
            ->findOrFail($request->question_id);


        $answerLogs = DB::table('game_answer_logs')
            ->where('game_id', $game->id)
            ->where('question_id', $question->id)
            ->get();

        $selectedAnswerIds = $answerLogs
            ->pluck('answer_id')
            ->toArray();

        $optionsFrozen = count($selectedAnswerIds) > 0;


        $answers = $question->answers
            // ->shuffle()
            ->values()
            ->map(function ($answer) use (
                $selectedAnswerIds,
                $optionsFrozen,
                $answerLogs,
                $lang
            ) {

                $answerLog = $answerLogs
                    ->where('answer_id', $answer->id)
                    ->first();

                return [
                    'id' => $answer->id,

                    'label' => $answer->label[$lang]
                        ?? $answer->label['en']
                        ?? null,

                    'image_url' => $answer->image_url,

                    'is_selected' => in_array(
                        $answer->id,
                        $selectedAnswerIds
                    ),

                    'is_correct' => $answerLog
                        ? (bool) $answerLog->is_correct
                        : false,

                    // 'is_disabled' => $optionsFrozen,
                ];
            });

        return ApiResponse::success(
            message: 'Question status fetched successfully.',
            data: [
                'current_question' => [
                    'id' => $question->id,

                    // 'title' => $question->title[$lang]
                    //     ?? $question->title['en']
                    //     ?? null,

                    // 'trivia' => collect(
                    //     is_array($question->trivia)
                    //         ? $question->trivia
                    //         : json_decode($question->trivia, true)
                    // )->map(function ($item) use ($lang) {

                    //     if (is_array($item)) {
                    //         return $item[$lang]
                    //             ?? $item['en']
                    //             ?? null;
                    //     }

                    //     return $item;
                    // })->filter()->values(),

                    // 'city' => $question->city[$lang]
                    //     ?? $question->city['en']
                    //     ?? null,

                    // 'question_type' => $question->question_type[$lang]  ?? $question->question_type['en']
                    //     ?? null,

                    'selected_answer_ids' => $selectedAnswerIds,

                    // 'options_frozen' => $optionsFrozen,

                    'answers' => $answers,
                ]
            ]
        );
    }


    public function checkTravelFeedback(Request $request)
    {
        $request->validate([
            'game_id' => 'required|exists:games,game_uuid',
            'question_id' => 'required|exists:questions,id',
        ]);

        $game = Game::where(
            'game_uuid',
            $request->game_id
        )->firstOrFail();

        $feedbackExists = UserTravelFeedback::query()
            ->where('game_id', $game->id)
            ->where('question_id', $request->question_id)
            ->exists();

        $questionCompleted = GameQuestionProgress::query()
            ->where('game_id', $game->id)
            ->where('question_id', $request->question_id)
            ->where('completed', 1)
            ->exists();

        return ApiResponse::success(
            'Feedback status fetched successfully',
            [
                'game_id' => $request->game_id,
                'question_id' => $request->question_id,
                'feedback_given' => $feedbackExists,
                'question_completed' => $questionCompleted,
            ]
        );
    }
    private function extractLanguageData($data, $lang)
    {
        $result = [];

        foreach ($data as $key => $value) {

            if (is_array($value)) {

                // Translation array
                if (array_key_exists('en', $value) || array_key_exists($lang, $value)) {

                    $result[$key] = $value[$lang]
                        ?? $value['en']
                        ?? null;
                } else {

                    $result[$key] = $this->extractLanguageData($value, $lang);
                }
            } else {

                $result[$key] = $value;
            }
        }

        return $result;
    }
}
