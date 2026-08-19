<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Stichoza\GoogleTranslate\GoogleTranslate;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::latest()->paginate(10);

        return view('pages.index', compact('pages'));
    }

    public function create(Request $request)
    {
        $pageSlug = $request->page_slug;

        if ($pageSlug) {

            $page = Page::where(
                'page_slug',
                $pageSlug
            )->first();

            if ($page) {

                return redirect()->route(
                    'pages.edit',
                    $page->id
                );
            }
        }

        $languages = Language::where(
            'is_active',
            1
        )->get();

        $currentLanguage =
            $request->current_language
            ?? 'en';

        return view(
            'pages.create',
            compact(
                'languages',
                'currentLanguage'
            )
        );
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'page_slug' => 'required|unique:pages,page_slug',
            // 'page_name' => 'required',
            'page_data' => 'required|array',
            'status' => 'required|boolean',
        ]);

        $pageData = $this->translatePageData(
            $request->page_data
        );

        Page::create([
            'page_slug' => $request->page_slug,
            'page_name' => Str::of($request->page_slug)
                ->replace('_', ' ')
                ->title(),
            'page_name' => $request->page_name,
            'page_data' => $pageData,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('pages.index')
            ->with('success', 'Page created successfully');
    }

    public function edit(Request $request, Page $page)
    {
        $languages = Language::where('is_active', 1)->get();

        $currentLanguage = $request->language
            ?? $languages->first()?->code
            ?? 'en';

        return view('pages.edit', compact(
            'page',
            'languages',
            'currentLanguage'
        ));
    }

    public function update(Request $request, Page $page)
    {
        $request->validate([
            'page_slug' => 'required',
            // 'page_name' => 'required',
            'page_data' => 'required|array',
            'status' => 'required|boolean',
        ]);


        $oldData = $page->page_data ?? [];


        // $newData = $request->page_data ?? [];
        $newData = $this->translatePageData(
            $request->page_data ?? []
        );


        $mergedData = array_replace_recursive(
            $oldData,
            $newData
        );



        $page->update([
            'page_slug' => $request->page_slug,
            'page_name' => Str::of($request->page_slug)
                ->replace('_', ' ')
                ->title(),
            'page_data' => $mergedData,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('pages.index')
            ->with('success', 'Page updated successfully');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()
            ->route('pages.index')
            ->with('success', 'Page deleted successfully');
    }

    private function translatePageData(array $pageData)
    {
        $languages = Language::where('is_active', 1)
            ->pluck('code')
            ->toArray();

        array_walk_recursive($pageData, function (&$value, $key) use ($languages) {

            if (!is_array($value)) {
                return;
            }
        });

        return $this->translateRecursive($pageData, $languages);
    }

    private function translateRecursive($data, $languages)
    {
        foreach ($data as $key => &$value) {

            if (is_array($value)) {

                // if array contains language values
                if (isset($value['en'])) {

                    $englishText = $value['en'];

                    foreach ($languages as $lang) {

                        if ($lang == 'en') {
                            continue;
                        }

                        // translate only if empty
                        if (empty($value[$lang])) {

                            try {

                                $translator = new GoogleTranslate($lang);

                                $value[$lang] = $translator->translate($englishText);
                            } catch (\Exception $e) {

                                $value[$lang] = $englishText;
                            }
                        }
                    }
                } else {

                    $value = $this->translateRecursive(
                        $value,
                        $languages
                    );
                }
            }
        }

        return $data;
    }
    public function translateMissing(Page $page)
    {
        $languages = Language::where('is_active', 1)
            ->pluck('code')
            ->toArray();

        $pageData = $page->page_data ?? [];

        $translate = function (&$items) use (&$translate, $languages) {

            foreach ($items as &$value) {

                if (!is_array($value)) {
                    continue;
                }

                // Final translation node
                if (isset($value['en'])) {

                    $englishText = trim($value['en']);

                    if (empty($englishText)) {
                        continue;
                    }

                    foreach ($languages as $lang) {

                        if ($lang === 'en') {
                            continue;
                        }

                        // translate only missing values
                        if (empty($value[$lang])) {

                            try {

                                $translator = new GoogleTranslate();

                                $translator->setSource('en');
                                $translator->setTarget($lang);

                                $value[$lang] = $translator
                                    ->translate($englishText);
                            } catch (\Exception $e) {

                                // fallback
                                $value[$lang] = $englishText;
                            }
                        }
                    }
                } else {

                    $translate($value);
                }
            }
        };

        $translate($pageData);

        $page->update([
            'page_data' => $pageData
        ]);

        return redirect()
            ->route('pages.index')
            ->with('success', 'Missing translations completed successfully.');
    }
}
