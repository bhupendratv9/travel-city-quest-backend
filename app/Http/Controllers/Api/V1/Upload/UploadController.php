<?php

namespace App\Http\Controllers\Api\V1\Upload;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Page;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function uploadJson(Request $request)
    {
        $request->validate([
            'page_slug' => 'required|string',
            'lang' => 'required|string',
            'json_file' => 'required|file|mimes:json,txt',
        ]);

        // Read uploaded file
        $jsonContent = file_get_contents(
            $request->file('json_file')->getRealPath()
        );

        // Decode JSON
        $decodedData = json_decode($jsonContent, true);

        // Validate JSON
        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid JSON format',
            ], 422);
        }

        $lang = $request->lang;

        // Find existing page
        $page = Page::where('page_slug', $request->page_slug)->first();


        if (!$page) {

            // Create fresh data with language
            $formattedData = [];

            foreach ($decodedData as $key => $value) {
                $formattedData[$key] = $this->formatLanguageData($value, $lang);
            }

            $page = Page::create([
                'page_slug' => $request->page_slug,
                'page_name' => ucfirst(str_replace('_', ' ', $request->page_slug)),
                'page_data' => $formattedData,
                'is_active' => 1,
            ]);
        } else {



            $existingData = $page->page_data ?? [];

            foreach ($decodedData as $key => $value) {

                // If section not exists
                if (!isset($existingData[$key])) {
                    $existingData[$key] = [];
                }

                $existingData[$key] = $this->mergeLanguageData(
                    $existingData[$key],
                    $value,
                    $lang
                );
            }

            $page->update([
                'page_data' => $existingData,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'JSON uploaded successfully',
            'data' => $page,
        ]);
    }

    public function getPageContent(Request $request)
    {
        $request->validate([
            'page_name' => 'required|string',
            'lang' => 'required|string',
        ]);

        $page = Page::where('page_slug', $request->page_name)
            ->where('status', 1)
            ->first();

        if (!$page) {
            return ApiResponse::error(
                'Page not found',
                404,
                404
            );
        }

        $lang = $request->lang;

        // page_data already casted as array
        $pageData = $page->page_data;

        $formattedData = $this->extractLanguageData($pageData, $lang);

        return ApiResponse::success(
            'Page content fetched successfully',
            $formattedData,
            200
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

    private function formatLanguageData($data, $lang)
    {
        // If direct string/value
        if (!is_array($data)) {
            return [
                $lang => $data
            ];
        }

        $formatted = [];

        foreach ($data as $key => $value) {

            if (is_array($value)) {
                $formatted[$key] = $this->formatLanguageData($value, $lang);
            } else {
                $formatted[$key] = [
                    $lang => $value
                ];
            }
        }

        return $formatted;
    }

    private function mergeLanguageData($existing, $newData, $lang)
    {
        // Handle direct string/value
        if (!is_array($newData)) {

            if (!is_array($existing)) {
                $existing = [];
            }

            $existing[$lang] = $newData;

            return $existing;
        }

        foreach ($newData as $key => $value) {

            if (is_array($value)) {

                if (!isset($existing[$key]) || !is_array($existing[$key])) {
                    $existing[$key] = [];
                }

                $existing[$key] = $this->mergeLanguageData(
                    $existing[$key],
                    $value,
                    $lang
                );
            } else {

                if (!isset($existing[$key]) || !is_array($existing[$key])) {
                    $existing[$key] = [];
                }

                $existing[$key][$lang] = $value;
            }
        }

        return $existing;
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'lang' => 'required|in:en,hi',
            'cities' => 'required|array|min:1',

            'cities.*.city_name' => 'required|string|max:255',
            'cities.*.state_name' => 'required|string|max:255',
            'cities.*.status' => 'required|boolean',
        ]);

        $lang = $request->lang;

        DB::beginTransaction();

        try {

            foreach ($request->cities as $item) {

                City::create([
                    'city_name' => [
                        $lang => $item['city_name']
                    ],
                    'state_name' => [
                        $lang => $item['state_name']
                    ],
                    'status' => $item['status']
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Cities imported successfully'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function bulkCityUpload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        $file = fopen($request->file('file')->getRealPath(), 'r');

        // Skip Header Row
        fgetcsv($file);

        $successCount = 0;

        while (($row = fgetcsv($file, 1000, ',')) !== false) {

            $cityNameEn  = trim($row[0] ?? '');
            $stateNameEn = trim($row[1] ?? '');
            $cityNameHi  = trim($row[2] ?? '');
            $stateNameHi = trim($row[3] ?? '');

            if (empty($cityNameEn)) {
                continue;
            }

            City::create([
                'city_name' => [
                    'en' => $cityNameEn,
                    'hi' => $cityNameHi,
                ],

                'state_name' => [
                    'en' => $stateNameEn,
                    'hi' => $stateNameHi,
                ],

                'status' => true,
            ]);

            $successCount++;
        }

        fclose($file);

        return response()->json([
            'success' => true,
            'message' => "{$successCount} cities imported successfully."
        ]);
    }
}
