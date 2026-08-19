<?php

namespace App\Http\Controllers\Api\V1\Game;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\UserBadge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\GameHelperService;
use Illuminate\Database\QueryException;

class LeaderboardController extends Controller
{
    protected GameHelperService $gameHelper;

    public function __construct(
        GameHelperService $gameHelper
    ) {
        $this->gameHelper = $gameHelper;
    }
    /*
    |--------------------------------------------------------------------------
    | LEADERBOARD
    |--------------------------------------------------------------------------
    */
    public function leaderboardGame(Request $request)
    {
        $gameCompletionData = null;
        if ($request->filled('game_id')) {

            $game = Game::where(
                'game_uuid',
                $request->game_id
            )->first();

            if (!$game) {
                return ApiResponse::error('Game not found');
            }
            try {
                $gameCompletionData = $this->gameHelper->completeGame($game);
            } catch (QueryException $e) {

                if (($e->errorInfo[1] ?? null) == 1062) {
                    $gameCompletionData = [
                        'game_completed' => false,
                        'already_played' => true,
                        'message' => 'You have already played today.'
                    ];
                } else {
                    throw $e;
                }
            }
            // $this->gameHelper->completeGame($game);
            // $gameCompletionData = $this->gameHelper->completeGame($game);
        }



        $type = $request->type ?? 'all_time';

        $query = Game::query()
            ->join('users', 'users.id', '=', 'games.user_id')
            ->whereNotNull('games.user_id')
            ->where('games.status', 'completed')
            ->where('users.is_guest', 0);

        if ($type === 'this_week') {
            $query->whereBetween('games.created_at', [
                now()->startOfWeek(),
                now()->endOfWeek(),
            ]);
        }

        // Get ALL ranked users first
        $rankings = $query
            ->select(
                'games.user_id',
                'users.name',
                'users.image',
                // DB::raw('SUM(COALESCE(games.final_score, 0)) as total_score'),
                DB::raw('SUM(games.final_score) as total_score'),
                DB::raw('COUNT(games.id) as total_games'),
            )
            ->groupBy(
                'games.user_id',
                'users.name',
                'users.image'
            )
            ->orderByDesc('total_score')
            ->get()
            ->values();

        // Add rank + badge
        $rankings = $rankings->map(function ($item, $index) {

            $badge = UserBadge::with('badge')
                ->where('user_id', $item->user_id)
                ->where('is_current', true)
                ->first();

            return [
                'rank' => $index + 1,

                'user_id' => $item->user_id,

                'name' => $item->name,

                'profile_image' => !empty($item->image)
                    ? asset($item->image)
                    : null,

                'score' => (int) $item->total_score,

                'games_played' => (int) $item->total_games,

                'badge' => [
                    'id' => $badge?->badge?->id,
                    'name' => $badge?->badge?->name,
                    'tier' => $badge?->badge?->tier,
                    'icon' => !empty($badge?->badge?->icon)
                        ? asset($badge->badge->icon)
                        : null,
                ],
            ];
        });

        // Top 10 leaderboard
        $topTen = $rankings->take(10)->values();

        // Top 3 section
        $topThree = $topTen->take(3)->values();

        // Remaining 7 section
        $others = $topTen->slice(3)->values();

        // Current user rank from FULL ranking list
        $myRank = null;

        if (auth()->check()) {
            $myRank = $rankings->firstWhere('user_id', auth()->id());
        }

        return ApiResponse::success(
            'Leaderboard fetched successfully',
            [
                'game' => $gameCompletionData,
                'type' => $type,

                'top_three' => $topThree,

                'leaderboard' => $others,

                'my_rank' => $myRank,
            ]
        );
    }

    private function completeGame($game)
    {
        return ApiResponse::success(
            'Game completed',
            $this->gameHelper->completeGame($game)
        );
    }
}
