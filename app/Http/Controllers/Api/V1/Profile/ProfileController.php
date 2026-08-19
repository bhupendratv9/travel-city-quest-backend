<?php

namespace App\Http\Controllers\Api\V1\Profile;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Avatar;
use App\Models\Badge;
use App\Models\Game;
use App\Models\Question;
use App\Models\User;
use App\Models\UserBadge;
use App\Models\UserDevice;
use App\Models\UserGameStat;
use App\Services\UploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function avatars()
    {
        $avatars = Avatar::where('status', 1)
            ->latest()
            ->get()
            ->map(function ($avatar) {

                return [
                    'id' => $avatar->id,
                    'name' => $avatar->name,
                    'image' => $avatar->image
                        ? asset($avatar->image)
                        : null,
                ];
            });

        return ApiResponse::success(
            'Avatar list fetched successfully.',
            $avatars
        );
    }

    public function badges()
    {
        $badges = Badge::where('status', 1)
            ->latest()
            ->get()
            ->map(function ($badges) {

                return [
                    'id' => $badges->id,
                    'name' => $badges->name,
                    'tier' => $badges->tier,
                    'min_points' => $badges->min_points,
                    'max_points' => $badges->max_points,
                    'image' => $badges->icon
                        ? asset($badges->icon)
                        : null,
                ];
            });

        return ApiResponse::success(
            'Badge list fetched successfully.',
            $badges
        );
    }

    // public function profileDetails()
    // {

    //     return ApiResponse::success(
    //         'User fetched successfully',
    //         new UserResource(auth()->user())
    //     );
    // }

    public function profileDetails()
    {
        $user = auth()->user();

        $stats = UserGameStat::where('user_id', $user->id)->first();

        $totalGamesPlayed = Game::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        /*
    |--------------------------------------------------------------------------
    | Today game played
    |--------------------------------------------------------------------------
    */
        $todayGamePlayed = Game::where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereDate('created_at', today())
            ->exists();

        /*
    |--------------------------------------------------------------------------
    | Check next available question day
    |--------------------------------------------------------------------------
    */
        $nextQuestionDate = null;

        if ($todayGamePlayed) {

            $nextQuestionDate = Question::where('status', 1)
                ->whereDate('display_date', '>', today())
                ->orderBy('display_date')
                ->value('display_date');
        }

        $todayScore = Game::where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereDate('created_at', today())
            ->sum('score');

        $totalScore = Game::where('user_id', $user->id)
            ->where('status', 'completed')
            ->sum('score');

        $bestScore = Game::where('user_id', $user->id)
            ->where('status', 'completed')
            ->max('score');

        $earnedBadges = UserBadge::with('badge')
            ->where('user_id', $user->id)
            ->latest('earned_at')
            ->get();

        $totalDaysPlayed = Game::where('user_id', $user->id)
            ->where('status', 'completed')
            ->selectRaw('COUNT(DISTINCT DATE(created_at)) as total')
            ->value('total');

        $average_score = round(
            $totalScore / max($totalGamesPlayed, 1),
            2
        );
        

        return ApiResponse::success(
            'User fetched successfully',
            [

                'user' => new UserResource($user),

                'game_stats' => [

                    'games_played' => $totalGamesPlayed,

                    'today_game_played' => $todayGamePlayed,

                    'next_questions_available_date' => $nextQuestionDate
                        ? \Carbon\Carbon::parse($nextQuestionDate)->format('Y-m-d')
                        : null,

                    'today_score' => (int) $todayScore,

                    'total_score' => (int) $totalScore,

                    'best_score' => (int) $bestScore,

                    'average_score' => $average_score ?? 0,

                    'current_streak' => $stats?->current_streak ?? 0,

                    'highest_streak' => $stats?->highest_streak ?? 0,

                    'first_attempt_wins' => $stats?->first_attempt_wins ?? 0,

                    'days_played' => (int) $totalDaysPlayed,
                ],

                'earned_badges' => $earnedBadges->map(function ($userBadge) {

                    return [

                        'id' => $userBadge->badge?->id,

                        'name' => $userBadge->badge?->name,

                        'tier' => $userBadge->badge?->tier,

                        'icon' => !empty($userBadge?->badge?->icon)
                            ? asset($userBadge->badge->icon)
                            : null,

                        'min_points' => $userBadge->badge?->min_points,

                        'max_points' => $userBadge->badge?->max_points,

                        'is_current' => $userBadge->is_current,

                        'leaderboard_top_count' =>
                        $userBadge->leaderboard_top_count,

                        'earned_at' => $userBadge->earned_at,
                    ];
                }),
            ]
        );
    }



    public function profileUpdate(
        Request $request,
        UploadService $uploadService
    ) {

        $request->validate([
            'name' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = auth()->user();

        /**
         * Prevent empty update
         */
        if (
            !$request->filled('name') &&
            !$request->hasFile('image')
        ) {
            return ApiResponse::validation([
                'message' => ['Nothing to update']
            ]);
        }

        /**
         * Update name
         */
        if ($request->filled('name')) {
            $user->name = $request->name;
        }

        /**
         * Update image
         */
        if ($request->hasFile('image')) {

            $image = $uploadService->uploadUserImage(
                $request->file('image')
            );

            $user->image = $image;
        }

        $user->save();

        return ApiResponse::success(
            'Profile updated successfully',
            new UserResource($user->fresh())
        );
    }

    public function getUser(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|integer',
            'email'   => 'nullable|email',
        ]);

        if (
            !$request->filled('user_id') &&
            !$request->filled('email')
        ) {
            return ApiResponse::validation([
                'message' => [
                    'Either user_id or email is required.'
                ]
            ]);
        }

        $user = User::with('devices')
            ->where(function ($query) use ($request) {

                if ($request->filled('user_id')) {
                    $query->where('id', $request->user_id);
                }

                if ($request->filled('email')) {
                    $query->orWhere('email', $request->email);
                }
            })
            ->first();

        if (!$user) {
            return ApiResponse::error(
                'User not found.'
            );
        }

        $stats = UserGameStat::where(
            'user_id',
            $user->id
        )->first();

        $gamesQuery = Game::where(
            'user_id',
            $user->id
        );

        return ApiResponse::success(
            'User fetched successfully.',
            [
                'user' => $user,

                'devices' => $user->devices,

                'game_stats' => [
                    'sessions_played' => $stats?->sessions_played ?? 0,
                    'total_points' => $stats?->total_points ?? 0,
                    'average_score' => $stats?->average_score ?? 0,
                    'first_attempt_wins' => $stats?->first_attempt_wins ?? 0,
                    'current_streak' => $stats?->current_streak ?? 0,
                    'highest_streak' => $stats?->highest_streak ?? 0,
                    'last_played_at' => $stats?->last_played_at,
                ],

                'games_summary' => [
                    'total_games' => (clone $gamesQuery)->count(),
                    'completed_games' => (clone $gamesQuery)
                        ->where('status', 'completed')
                        ->count(),

                    'total_score' => (clone $gamesQuery)
                        ->where('status', 'completed')
                        ->sum('score'),

                    'best_score' => (clone $gamesQuery)
                        ->where('status', 'completed')
                        ->max('score') ?? 0,
                ],
            ]
        );
    }

    /**
     * Delete user and all related data
     */
    public function deleteUser(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|integer',
            'email'   => 'nullable|email',
        ]);

        if (
            !$request->filled('user_id') &&
            !$request->filled('email')
        ) {
            return ApiResponse::validation([
                'message' => [
                    'Either user_id or email is required.'
                ]
            ]);
        }

        $user = User::where(function ($query) use ($request) {

            if ($request->filled('user_id')) {
                $query->where('id', $request->user_id);
            }

            if ($request->filled('email')) {
                $query->orWhere('email', $request->email);
            }
        })->first();

        if (!$user) {
            return ApiResponse::error(
                'User not found.',
            );
        }

        DB::transaction(function () use ($user) {

            UserDevice::where(
                'user_id',
                $user->id
            )->delete();

            UserGameStat::where(
                'user_id',
                $user->id
            )->delete();

            UserBadge::where(
                'user_id',
                $user->id
            )->delete();

            Game::where(
                'user_id',
                $user->id
            )->delete();

            $user->tokens()->delete();

            $user->delete();
        });

        return ApiResponse::success(
            'User and all related data deleted successfully.'
        );
    }
}
