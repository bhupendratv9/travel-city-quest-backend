<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Badge;
use App\Models\Game;
use App\Models\Question;
use App\Models\UserBadge;
use App\Models\UserGameStat;
use App\Models\GameQuestionProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GameHelperService
{
    public function getCorrectAnswers($question, $lang = 'en')
    {
        return $question->answers
            ->where('is_correct', 1)
            ->map(function ($a) use ($lang) {

                return [
                    'id' => $a->id,
                    'label' => $a->label[$lang]
                        ?? $a->label['en']
                        ?? null,
                    'image_url' => $a->image_url,
                ];
            })
            ->values();
    }

    public function getWrongAnswers($question, $game, $lang = 'en')
    {
        $pickedWrongIds = DB::table('game_answer_logs')
            ->where('game_id', $game->id)
            ->where('question_id', $question->id)
            ->where('is_correct', 0)
            ->pluck('answer_id')
            ->toArray();

        return $question->answers
            ->whereIn('id', $pickedWrongIds)
            ->map(function ($a) use ($lang) {

                return [
                    'id' => $a->id,
                    'label' => $a->label[$lang]
                        ?? $a->label['en']
                        ?? null,
                    'image_url' => $a->image_url,
                ];
            })
            ->values();
    }

    public function getRank($stats)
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

    public function calculateQuestionScore($wrongAttempts)
    {
        return match (true) {
            $wrongAttempts === 0 => 50,
            $wrongAttempts === 1 => 40,
            $wrongAttempts === 2 => 30,
            $wrongAttempts === 3 => 20,
            default => 10,
        };
    }

    public function calculateBonuses($game)
    {
        $user = auth()->user();

        if (!$user) {

            return [
                'bonus_score' => 0,
                'bonuses' => []
            ];
        }

        $stats = UserGameStat::firstOrCreate([
            'user_id' => $user->id
        ]);

        $bonus = 0;
        $bonuses = [];

        if ($stats->sessions_played == 0) {

            $bonus += 20;
            $bonuses['first_play_bonus'] = 20;
        }

        $perfectSession = GameQuestionProgress::where(
            'game_id',
            $game->id
        )
            ->where('wrong_attempts', '>', 0)
            ->doesntExist();

        if ($perfectSession) {

            $bonus += 25;
            $bonuses['perfect_session'] = 25;
        }

        if (
            $stats->last_played_at &&
            Carbon::parse($stats->last_played_at)->isYesterday()
        ) {

            $stats->increment('current_streak');
        } else {

            $stats->current_streak = 1;
        }

        if ($stats->current_streak >= 3) {

            $bonus += 10;
            $bonuses['streak_bonus'] = 10;
        }

        if ($stats->current_streak == 7) {

            $bonus += 50;
            $bonuses['explorer_bonus'] = 50;
        }

        $perfectQuestions = GameQuestionProgress::where(
            'game_id',
            $game->id
        )
            ->where('wrong_attempts', 0)
            ->count();

        $stats->increment(
            'first_attempt_wins',
            $perfectQuestions
        );

        $stats->sessions_played += 1;

        $stats->total_points += ($game->score + $bonus);

        $stats->average_score = floor(
            $stats->total_points / max($stats->sessions_played, 1)
        );

        $stats->highest_streak = max(
            $stats->highest_streak,
            $stats->current_streak
        );

        $stats->last_played_at = today();

        $stats->save();

        $badge = Badge::query()
            ->where('status', 1)
            ->where('min_points', '<=', $stats->average_score)
            ->where('max_points', '>=', $stats->average_score)
            ->first();

        if ($badge) {

            UserBadge::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'badge_id' => $badge->id,
                ],
                [
                    'is_current' => true,
                    'earned_at' => now(),
                ]
            );

            UserBadge::where('user_id', $user->id)
                ->where('badge_id', '!=', $badge->id)
                ->update([
                    'is_current' => false
                ]);
        }

        return [
            'bonus_score' => $bonus,
            'bonuses' => $bonuses
        ];
    }

    public function buildJourney($game)
    {
        return Question::query()
            ->whereIn('id', $game->question_ids ?? [])
            ->with([
                'answers:id,question_id,image_url,is_correct'
            ])
            ->select('id', 'city')
            ->get()
            ->map(function ($q) use ($game) {

                $progress = GameQuestionProgress::where(
                    'game_id',
                    $game->id
                )
                    ->where(
                        'question_id',
                        $q->id
                    )
                    ->first();

                $questionScore = $progress
                    ? $this->calculateQuestionScore(
                        $progress->wrong_attempts
                    )
                    : 0;

                $correctAnswer = $q->answers
                    ->where('is_correct', 1)
                    ->first();

                return [
                    'question_id' => $q->id,
                    'city' => $q->city['en'] ?? null,
                    'score' => $questionScore,
                    'score_display' => $questionScore . '/50',
                    'max_score' => 50,
                    'wrong_attempts' => $progress?->wrong_attempts ?? 0,
                    'correct_answer_image' => $correctAnswer?->image_url,
                ];
            });
    }
    public function completeGame($game)
    {
        logger()->info('START GAME AUTH', [
            'check' => auth()->check(),
            'user_id' => auth()->id(),
        ]);
        $user = auth()->user();

        $userType = $user ? $user->type : 'guest';

        $bonusData = $this->calculateBonuses($game);

        $updateData = [
            'bonus_score' => $bonusData['bonus_score'],
            'final_score' => $game->score,
            'status' => 'completed',
        ];

        $alreadyPlayedToday = false;

        if ($user) {
            $alreadyPlayedToday = Game::where('user_id', $user->id)
                ->where('game_date', today()->toDateString())
                ->where('id', '!=', $game->id)
                ->exists();

            if (!$alreadyPlayedToday) {
                $updateData['user_id'] = $user->id;
                $updateData['user_type'] = $userType;
            }
        }

        $game->update($updateData);

        // $game->update([
        //     'user_id' => $user?->id,
        //     'user_type' => $userType,
        //     'bonus_score' => $bonusData['bonus_score'],
        //     //    'final_score' => $game->score + $bonusData['bonus_score'],
        //     'final_score' => $game->score,
        //     'status' => 'completed',
        // ]);
        if ($game->user_id) {

            $this->rebuildUserStats($game->user_id);

            $stats = UserGameStat::where(
                'user_id',
                $game->user_id
            )->first();
        }

        $stats = null;

        if ($game->user_id) {
            $stats = UserGameStat::where(
                'user_id',
                $game->user_id
            )->first();
        }

        $totalQuestions = count($game->question_ids ?? []);

        $wrongAttempts = GameQuestionProgress::where(
            'game_id',
            $game->id
        )->sum('wrong_attempts');

        $correctAnswers = GameQuestionProgress::where(
            'game_id',
            $game->id
        )->sum('correct_found');

        $accuracy = ($correctAnswers + $wrongAttempts) > 0
            ? round(
                ($correctAnswers / ($correctAnswers + $wrongAttempts)) * 100
            )
            : 0;

        $journey = $this->buildJourney($game);

        return [
            'game_completed' => true,

            'already_played' => $alreadyPlayedToday,
            'message' => $alreadyPlayedToday
                ? 'You have already played today. This game was not added to your account.'
                : null,

            'score' => $game->score,

            'final_score' => $game->score,

            'score_board' => [
                'total_score' => $game->score,
                'max_score' => $totalQuestions * 50,
                'display' => $game->score . '/' . ($totalQuestions * 50),
            ],

            'stats' => [
                'accuracy' => $accuracy . '%',
                'rank_earned' => $this->getRank($stats),
                'wrong_picks' => $wrongAttempts,
            ],

            'journey' => $journey,

            'bonuses' => $bonusData['bonuses'],
        ];
    }

    public function rebuildUserStats(int $userId): void
    {
        $games = Game::query()
            ->where('user_id', $userId)
            ->where('status', 'completed')
            ->get();

        $totalPoints = $games->sum(function ($game) {

            return $game->final_score ?? 0;
        });

        $sessionsPlayed = $games->count();

        $averageScore = $sessionsPlayed > 0
            ? floor($totalPoints / $sessionsPlayed)
            : 0;

        $stats = UserGameStat::firstOrCreate([
            'user_id' => $userId,
        ]);

        $stats->update([
            'sessions_played' => $sessionsPlayed,
            'total_points' => $totalPoints,
            'average_score' => $averageScore,
        ]);

        $badge = Badge::query()
            ->where('status', 1)
            ->where('min_points', '<=', $averageScore)
            ->where('max_points', '>=', $averageScore)
            ->first();

        if ($badge) {

            UserBadge::where('user_id', $userId)
                ->update([
                    'is_current' => false
                ]);

            UserBadge::updateOrCreate(
                [
                    'user_id' => $userId,
                    'badge_id' => $badge->id,
                ],
                [
                    'is_current' => true,
                    'earned_at' => now(),
                ]
            );
        }
    }
}
