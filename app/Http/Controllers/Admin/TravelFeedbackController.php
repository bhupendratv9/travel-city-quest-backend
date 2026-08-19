<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserTravelFeedback;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CityEmailsExport;

class TravelFeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = UserTravelFeedback::select(
            'user_id',
            DB::raw('COUNT(*) as total_feedbacks'),
            DB::raw('COUNT(DISTINCT city_id) as total_cities')
        )
            ->whereNotNull('user_id')
            ->with('user')
            ->groupBy('user_id')
            ->paginate(20, ['*'], 'feedback_page');

        $cityWiseFeedback = UserTravelFeedback::select(
            'city_id',
            'city_name',
            DB::raw("
            GROUP_CONCAT(
                CASE
                    WHEN visited_before='yes' AND visit_again='yes'
                    THEN users.email
                END SEPARATOR ', '
            ) as visit_again_yes_emails
        "),
            DB::raw("
            GROUP_CONCAT(
                CASE
                    WHEN visited_before='yes' AND visit_again='maybe'
                    THEN users.email
                END SEPARATOR ', '
            ) as visit_again_maybe_emails
        ")
        )
            ->leftJoin('users', 'users.id', '=', 'user_travel_feedback.user_id')
            ->groupBy('city_id', 'city_name')
            ->get();

        $cities = UserTravelFeedback::select(
            'user_travel_feedback.city_id',
            'user_travel_feedback.city_name',
            DB::raw('COUNT(DISTINCT user_travel_feedback.user_id) as total_users')
        )
            ->join(
                'users',
                'users.id',
                '=',
                'user_travel_feedback.user_id'
            )
            ->where('users.type', 'google')
            ->whereNotNull('user_travel_feedback.city_id')
            ->whereNotNull('user_travel_feedback.city_name')
            ->where('user_travel_feedback.city_name', '!=', '')
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('user_travel_feedback.visited_before', 'yes')
                        ->whereIn(
                            'user_travel_feedback.visit_again',
                            ['yes', 'maybe']
                        );
                })->orWhere(
                    'user_travel_feedback.would_like_to_visit',
                    'yes'
                );
            })
            ->groupBy(
                'user_travel_feedback.city_id',
                'user_travel_feedback.city_name'
            )
            ->paginate(20, ['*'], 'city_page');

        return view(
            'travel-feedback.index',
            compact('feedbacks', 'cities')
        );
    }

    public function show($userId)
    {
        $feedbacks = UserTravelFeedback::with([
            'user',
            'question'
        ])
            ->where('user_id', $userId)
            ->latest()
            ->get();

        $user = $feedbacks->first()?->user;

        return view('travel-feedback.show', compact(
            'feedbacks',
            'user'
        ));
    }

    public function cityUsers($cityId)
    {
        $users = UserTravelFeedback::with('user')
            ->where('city_id', $cityId)
            ->where('visited_before', 'yes')
            ->whereIn('visit_again', ['yes', 'maybe'])
            ->get();

        $cityName = $users->first()?->city_name['en'] ?? 'Unknown City';

        return view(
            'travel-feedback.city-users',
            compact(
                'users',
                'cityName',
                'cityId'
            )
        );
    }

    // public function downloadEmails($cityId)
    // {
    //     $city = UserTravelFeedback::where('city_id', $cityId)->first();

    //     $cityName = $city?->city_name['en'] ?? $cityId;

    //     return Excel::download(
    //         new CityEmailsExport($cityId),
    //         str_replace(' ', '_', $cityName) . '_interested_players.xlsx'
    //     );
    // }

    public function cityView($cityId)
    {
        $users = UserTravelFeedback::join(
            'users',
            'users.id',
            '=',
            'user_travel_feedback.user_id'
        )
            ->where('user_travel_feedback.city_id', $cityId)
            ->where('users.type', 'google')
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('user_travel_feedback.visited_before', 'yes')
                        ->whereIn('user_travel_feedback.visit_again', ['yes', 'maybe']);
                })
                    ->orWhere('user_travel_feedback.would_like_to_visit', 'yes');
            })
            ->select(
                'users.name',
                'users.email',
                'user_travel_feedback.city_name',
                'user_travel_feedback.visited_before',
                'user_travel_feedback.visit_again',
                'user_travel_feedback.would_like_to_visit',
                'user_travel_feedback.created_at'
            )
            ->get();

        $cityName = $users->first()?->city_name['en'] ?? 'Unknown City';

        return view(
            'travel-feedback.city-view',
            compact('users', 'cityName')
        );
    }

    public function downloadEmails($cityId)
    {
        $users = UserTravelFeedback::join(
            'users',
            'users.id',
            '=',
            'user_travel_feedback.user_id'
        )
            ->where('user_travel_feedback.city_id', $cityId)
            ->where('users.type', 'google')
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('user_travel_feedback.visited_before', 'yes')
                        ->whereIn('user_travel_feedback.visit_again', ['yes', 'maybe']);
                })
                    ->orWhere('user_travel_feedback.would_like_to_visit', 'yes');
            })
            ->select(
                'users.name',
                'users.email',
                'user_travel_feedback.visited_before',
                'user_travel_feedback.visit_again',
                'user_travel_feedback.would_like_to_visit'
            )
            ->get();

        $fileName = 'city_' . $cityId . '_emails.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$fileName}",
        ];

        $callback = function () use ($users) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Name',
                'Email',
                'Visited Before',
                'Visit Again',
                'Would Like To Visit'
            ]);

            foreach ($users as $user) {
                fputcsv($file, [
                    $user->name,
                    $user->email,
                    $user->visited_before,
                    $user->visit_again,
                    $user->would_like_to_visit,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
