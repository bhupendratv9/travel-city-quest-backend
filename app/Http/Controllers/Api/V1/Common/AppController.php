<?php

namespace App\Http\Controllers\Api\V1\Common;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;

class AppController extends Controller
{
    public function language()
    {
        $languages = Language::where('is_active', 1)
            ->select('id', 'name', 'code', 'native_name')
            ->orderBy('name')
            ->get();

        return ApiResponse::success(
            'Languages fetched successfully',
            $languages
        );
    }
}
