<?php

namespace App\Http\Controllers\Admin;

use App\Models\Language;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LanguageController extends Controller
{

    public function index()
    {
        $languageMap = [
            'en'  => ['name' => 'English',   'native' => 'English'],
            'hi'  => ['name' => 'Hindi',     'native' => 'हिन्दी'],
            'bn'  => ['name' => 'Bengali',   'native' => 'বাংলা'],
            'ta'  => ['name' => 'Tamil',     'native' => 'தமிழ்'],
            'te'  => ['name' => 'Telugu',    'native' => 'తెలుగు'],
            'mr'  => ['name' => 'Marathi',   'native' => 'मराठी'],
            'gu'  => ['name' => 'Gujarati',  'native' => 'ગુજરાતી'],
            'kn'  => ['name' => 'Kannada',   'native' => 'ಕನ್ನಡ'],
            'ml'  => ['name' => 'Malayalam', 'native' => 'മലയാളം'],
            'pa'  => ['name' => 'Punjabi',   'native' => 'ਪੰਜਾਬੀ'],
            'ur'  => ['name' => 'Urdu',      'native' => 'اردو'],
            'or'  => ['name' => 'Odia',      'native' => 'ଓଡ଼ିଆ'],
            'as'  => ['name' => 'Assamese',  'native' => 'অসমীয়া'],
            'ne'  => ['name' => 'Nepali',    'native' => 'नेपाली'],
            'sd'  => ['name' => 'Sindhi',    'native' => 'سنڌي'],
            'ks'  => ['name' => 'Kashmiri',  'native' => 'کٲشُر'],
            'doi' => ['name' => 'Dogri',     'native' => 'डोगरी'],
            'mni' => ['name' => 'Manipuri',  'native' => 'ꯃꯤꯇꯩꯂꯣꯟ'],
            'sa'  => ['name' => 'Sanskrit',  'native' => 'संस्कृतम्'],
        ];

        $languagesa = Language::orderByDesc('is_default')
            ->orderBy('name', 'asc')
            ->get();

        return view('languages.index', compact('languageMap', 'languagesa'));
    }



    public function create()
    {
        $languageMap = [
            'en'  => ['name' => 'English',   'native' => 'English'],
            'hi'  => ['name' => 'Hindi',     'native' => 'हिन्दी'],
            'bn'  => ['name' => 'Bengali',   'native' => 'বাংলা'],
            'ta'  => ['name' => 'Tamil',     'native' => 'தமிழ்'],
            'te'  => ['name' => 'Telugu',    'native' => 'తెలుగు'],
            'mr'  => ['name' => 'Marathi',   'native' => 'मराठी'],
            'gu'  => ['name' => 'Gujarati',  'native' => 'ગુજરાતી'],
            'kn'  => ['name' => 'Kannada',   'native' => 'ಕನ್ನಡ'],
            'ml'  => ['name' => 'Malayalam', 'native' => 'മലയാളം'],
            'pa'  => ['name' => 'Punjabi',   'native' => 'ਪੰਜਾਬੀ'],
            'ur'  => ['name' => 'Urdu',      'native' => 'اردو'],
            'or'  => ['name' => 'Odia',      'native' => 'ଓଡ଼ିଆ'],
            'as'  => ['name' => 'Assamese',  'native' => 'অসমীয়া'],
            'ne'  => ['name' => 'Nepali',    'native' => 'नेपाली'],
            'sd'  => ['name' => 'Sindhi',    'native' => 'سنڌي'],
            'ks'  => ['name' => 'Kashmiri',  'native' => 'کٲشُر'],
            'doi' => ['name' => 'Dogri',     'native' => 'डोगरी'],
            'mni' => ['name' => 'Manipuri',  'native' => 'ꯃꯤꯇꯩꯂꯣꯟ'],
            'sa'  => ['name' => 'Sanskrit',  'native' => 'संस्कृतम्'],
        ];
        $existingCodes = Language::pluck('code')->toArray();
        return view('languages.create', compact('languageMap',  'existingCodes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'native_name' => ['required', 'string', 'max:255'],
            'code'        => ['required', 'string', 'max:10', 'unique:languages,code'],
            'is_active'   => ['required', 'boolean'],
            'is_default'  => ['nullable', 'boolean'],
        ]);

        $validated['is_default'] = $request->boolean('is_default');

        if ($validated['is_default']) {
            Language::query()->update([
                'is_default' => 0
            ]);
        }

        Language::create($validated);

        return redirect()
            ->route('languages.index')
            ->with('success', 'Language created successfully.');
    }

    public function edit(Language $language)
    {
        $languageMap = [
            'en'  => ['name' => 'English',   'native' => 'English'],
            'hi'  => ['name' => 'Hindi',     'native' => 'हिन्दी'],
            'bn'  => ['name' => 'Bengali',   'native' => 'বাংলা'],
            'ta'  => ['name' => 'Tamil',     'native' => 'தமிழ்'],
            'te'  => ['name' => 'Telugu',    'native' => 'తెలుగు'],
            'mr'  => ['name' => 'Marathi',   'native' => 'मराठी'],
            'gu'  => ['name' => 'Gujarati',  'native' => 'ગુજરાતી'],
            'kn'  => ['name' => 'Kannada',   'native' => 'ಕನ್ನಡ'],
            'ml'  => ['name' => 'Malayalam', 'native' => 'മലയാളം'],
            'pa'  => ['name' => 'Punjabi',   'native' => 'ਪੰਜਾਬੀ'],
            'ur'  => ['name' => 'Urdu',      'native' => 'اردو'],
            'or'  => ['name' => 'Odia',      'native' => 'ଓଡ଼ିଆ'],
            'as'  => ['name' => 'Assamese',  'native' => 'অসমীয়া'],
            'ne'  => ['name' => 'Nepali',    'native' => 'नेपाली'],
            'sd'  => ['name' => 'Sindhi',    'native' => 'سنڌي'],
            'ks'  => ['name' => 'Kashmiri',  'native' => 'کٲشُر'],
            'doi' => ['name' => 'Dogri',     'native' => 'डोगरी'],
            'mni' => ['name' => 'Manipuri',  'native' => 'ꯃꯤꯇꯩꯂꯣꯟ'],
            'sa'  => ['name' => 'Sanskrit',  'native' => 'संस्कृतम्'],
        ];

        $existingCodes = Language::where('id', '!=', $language->id)
            ->pluck('code')
            ->toArray();

        return view('languages.edit', compact(
            'languageMap',
            'language',
            'existingCodes'
        ));
    }

    public function update(
        Request $request,
        Language $language
    ) {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'native_name' => ['required', 'string', 'max:255'],
            'code'        => [
                'required',
                'string',
                'max:10',
                'unique:languages,code,' . $language->id,
            ],
            'is_active'   => ['required', 'boolean'],
            'is_default'  => ['nullable', 'boolean'],
        ]);

        $validated['is_default'] = $request->boolean('is_default');

        if ($validated['is_default']) {
            Language::where('id', '!=', $language->id)
                ->update([
                    'is_default' => 0
                ]);
        }

        $language->update($validated);

        return redirect()
            ->route('languages.index')
            ->with('success', 'Language updated successfully.');
    }

    public function destroy(Language $language)
    {
        if ($language->is_default) {
            return back()->with(
                'error',
                'Default language cannot be deleted.'
            );
        }

        $language->delete();

        return redirect()
            ->route('languages.index')
            ->with('success', 'Language deleted successfully.');
    }
    public function switch(string $code)
    {
        $language = Language::where('code', $code)
            ->where('is_active', 1)
            ->first();

        if (!$language) {

            return back()->with(
                'error',
                'Language not found.'
            );
        }

        session([
            'locale' => $language->code
        ]);

        session()->save();

        app()->setLocale($language->code);

        return back()->with(
            'success',
            'Language switched successfully.'
        );
    }
}
