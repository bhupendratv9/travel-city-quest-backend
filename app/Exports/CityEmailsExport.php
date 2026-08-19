<?php

namespace App\Exports;

use App\Models\UserTravelFeedback;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CityEmailsExport implements FromCollection, WithHeadings
{
    protected $cityId;

    public function __construct($cityId)
    {
        $this->cityId = $cityId;
    }

    public function collection()
    {
        return UserTravelFeedback::join(
            'users',
            'users.id',
            '=',
            'user_travel_feedback.user_id'
        )
            ->where('user_travel_feedback.city_id', $this->cityId)
            ->where('user_travel_feedback.visited_before', 'yes')
            ->whereIn('user_travel_feedback.visit_again', ['yes', 'maybe'])
            ->select(
                'users.name',
                'users.email',
                'user_travel_feedback.visited_before',
                'user_travel_feedback.visit_again'
            )
            ->get();
    }

    public function headings(): array
    {
        return [
            'Player Name',
            'Email',
            'Visited Before',
            'Visit Again Status',
        ];
    }
}
