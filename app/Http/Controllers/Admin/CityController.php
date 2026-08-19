<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Language;
use Illuminate\Http\Request;
use Stichoza\GoogleTranslate\GoogleTranslate;

class CityController extends Controller
{
    /**
     * Display listing
     */
    public function index()
    {
        $cities = City::orderByRaw("JSON_UNQUOTE(JSON_EXTRACT(city_name, '$.en')) ASC")
            ->paginate(10);
        // $cities = City::latest()->paginate(10);
        // $languages = Language::where('is_active', 1)->paginate(10);

        return view('cities.index', compact('cities'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        // $city = new City();

        return view('cities.create');
    }

    /**
     * Store city
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'city_name'  => 'required|array',
            'state_name' => 'required|array',
            'status'     => 'required|boolean',
        ]);

        City::create([

            'city_name' => array_filter(
                $request->city_name,
                fn($value) => !empty($value)
            ),

            'state_name' => array_filter(
                $request->state_name,
                fn($value) => !empty($value)
            ),

            'status' => $request->status,

        ]);


        return redirect()
            ->route('cities.index')
            ->with('success', 'City created successfully.');
    }

    /**
     * Show edit form
     */
    public function edit(City $city)
    {
        return view('cities.edit', compact('city'));
    }

    /**
     * Update city
     */
    public function update(Request $request, City $city)
    {
        $request->validate([
            'city_name'  => 'required|array',
            'state_name' => 'required|array',
            'status'     => 'required|boolean',
        ]);

        $city->update([

            'city_name' => array_merge(
                $city->city_name ?? [],
                array_filter(
                    $request->city_name ?? [],
                    fn($value) => !empty($value)
                )
            ),

            'state_name' => array_merge(
                $city->state_name ?? [],
                array_filter(
                    $request->state_name ?? [],
                    fn($value) => !empty($value)
                )
            ),

            'status' => $request->status,

        ]);

        return redirect()
            ->route('cities.index')
            ->with('success', 'City updated successfully.');
    }

    /**
     * Delete city
     */
    public function destroy(City $city)
    {
        $city->delete();

        return redirect()
            ->route('cities.index')
            ->with('success', 'City deleted successfully.');
    }

    public function translateMissing(Request $request, City $city)
    {
        $languages = Language::where('is_active', 1)
            ->pluck('code')
            ->toArray();

        $cityName = $city->city_name ?? [];
        $stateName = $city->state_name ?? [];

        foreach ($languages as $lang) {

            if ($lang !== 'en' && empty($cityName[$lang])) {

                try {

                    $translator = new GoogleTranslate();

                    $translator->setSource('en');
                    $translator->setTarget($lang);

                    $cityName[$lang] = $translator->translate(
                        $cityName['en'] ?? ''
                    );
                } catch (\Exception $e) {
                }
            }

            if ($lang !== 'en' && empty($stateName[$lang])) {

                try {

                    $translator = new GoogleTranslate();

                    $translator->setSource('en');
                    $translator->setTarget($lang);

                    $stateName[$lang] = $translator->translate(
                        $stateName['en'] ?? ''
                    );
                } catch (\Exception $e) {
                }
            }
        }

        $city->update([
            'city_name'  => $cityName,
            'state_name' => $stateName,
        ]);

        return redirect()
            ->route('cities.index', [
                'page' => $request->page
            ])
            ->with('success', 'Missing translations completed.');
    }
}
