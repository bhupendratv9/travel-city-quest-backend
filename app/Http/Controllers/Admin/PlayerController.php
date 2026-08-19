<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Game;
use App\Models\UserBadge;
use App\Models\UserGameStat;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PlayerController extends Controller
{

    public function index()
    {
        $players = User::whereIn('type', [
            'guest',
            'google',
            'registered'
        ])

            ->latest()

            ->paginate(10);


        return view('players.index', compact('players'));
    }

    public function show($id)
    {
        $player = User::findOrFail($id);

        $stats = UserGameStat::where('user_id', $player->id)->first();

        $games = Game::where('user_id', $player->id)
            ->where('status', 'completed')
            ->latest()
            ->get();

        $gameIds = $games->pluck('id');

        $logs = DB::table('game_answer_logs')
            ->whereIn('game_id', $gameIds)
            ->get()
            ->groupBy('game_id');

        /*
    |---------------------------------------
    | TODAY SCORE (FIXED MISSING VARIABLE)
    |---------------------------------------
    */
        $todayScore = $games
            ->where('created_at', '>=', Carbon::today())
            ->sum('score');

        /*
    |---------------------------------------
    | GAME JOURNEY
    |---------------------------------------
    */
        $gameJourneys = $games->map(function ($game) use ($logs) {

            $gameLogs = $logs[$game->id] ?? collect();

            $questions = $gameLogs->groupBy('question_id')->map(function ($items) {

                $correct = $items->where('is_correct', 1)->count();
                $wrong = $items->where('is_correct', 0)->count();
                $total = $items->count();

                $accuracy = $total > 0
                    ? round(($correct / $total) * 100, 2)
                    : 0;

                return [
                    'correct' => $correct,
                    'wrong' => $wrong,
                    'total' => $total,
                    'accuracy' => $accuracy,
                    'answers' => $items->map(function ($i) {
                        return [
                            'answer_id' => $i->answer_id,
                            'is_correct' => $i->is_correct,
                        ];
                    })->values()
                ];
            });

            $total = $gameLogs->count();
            $correct = $gameLogs->where('is_correct', 1)->count();
            $wrong = $gameLogs->where('is_correct', 0)->count();

            $accuracy = $total > 0
                ? round(($correct / $total) * 100, 2)
                : 0;

            return [
                'game_id' => $game->id,
                'game_uuid' => $game->game_uuid,
                'score' => $game->score ?? 0,
                'created_at' => $game->created_at,
                'total' => $total,
                'correct' => $correct,
                'wrong' => $wrong,
                'accuracy' => $accuracy,
                'questions' => $questions
            ];
        });

        /*
    |---------------------------------------
    | GLOBAL STATS
    |---------------------------------------
    */
        $totalGamesPlayed = $games->count();
        $totalScore = $games->sum('score');
        $bestScore = $games->max('score') ?? 0;

        $averageScore = $totalGamesPlayed > 0
            ? $totalScore / $totalGamesPlayed
            : 0;

        /*
    |---------------------------------------
    | HEATMAP (RENAMED FIX)
    |---------------------------------------
    */
        $heatmap = DB::table('game_answer_logs')
            ->whereIn('game_id', $gameIds)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as games')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get()
            ->mapWithKeys(fn($row) => [
                $row->date => ['games' => $row->games]
            ]);

        /*
    |---------------------------------------
    | TREND
    |---------------------------------------
    */
        $trend = $games->map(function ($g) {
            return [
                'date' => Carbon::parse($g->created_at)->format('Y-m-d'),
                'score' => $g->score
            ];
        });

        /*
    |---------------------------------------
    | BADGES
    |---------------------------------------
    */
        $earnedBadges = UserBadge::with('badge')
            ->where('user_id', $player->id)
            ->latest('earned_at')
            ->get();

        /*
    |---------------------------------------
    | RANK
    |---------------------------------------
    */
        $usersScores = Game::selectRaw('user_id, SUM(score) as total_score')
            ->where('status', 'completed')
            ->groupBy('user_id')
            ->pluck('total_score', 'user_id');

        $rank = $usersScores->sortDesc()->keys()->search($player->id);
        $rank = $rank !== false ? $rank + 1 : 1;

        return view('players.show', compact(
            'player',
            'stats',
            'gameJourneys',
            'totalGamesPlayed',
            'totalScore',
            'bestScore',
            'averageScore',
            'todayScore',
            'trend',
            'heatmap',
            'earnedBadges',
            'rank'
        ));
    }
}
