<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\Request;

class GlobalSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = trim($request->q);

        $results = collect();

        /*
    |--------------------------------------------------------------------------
    | Users
    |--------------------------------------------------------------------------
    */

        User::query()
            ->where('name', 'LIKE', "%{$query}%")
            ->orWhere('email', 'LIKE', "%{$query}%")
            ->orWhere('mobile', 'LIKE', "%{$query}%")
            ->get()
            ->each(function ($item) use (&$results) {

                $results->push([
                    'type' => 'User',
                    'title' => $item->name,
                    'url'   => route('players.show', $item->id),
                ]);
            });

        /*
    |--------------------------------------------------------------------------
    | Pages
    |--------------------------------------------------------------------------
    */

        Page::query()
            ->where('page_name', 'LIKE', "%{$query}%")
            ->orWhere('page_slug', 'LIKE', "%{$query}%")
            ->get()
            ->each(function ($item) use (&$results) {

                $results->push([
                    'type' => 'Page',
                    'title' => $item->page_name,
                    'url' => route('pages.edit', $item->id),
                ]);
            });

        /*
    |--------------------------------------------------------------------------
    | Questions
    |--------------------------------------------------------------------------
    */

        Question::all()
            ->filter(function ($item) use ($query) {

                return str_contains(
                    strtolower(json_encode($item->title)),
                    strtolower($query)
                );
            })
            ->each(function ($item) use (&$results) {

                $results->push([
                    'type' => 'Question',
                    'title' => $item->title['en'] ?? 'Question',
                    'url' => route('question.edit', $item->id),
                ]);
            });

        return view('search.results', compact('results', 'query'));
    }
}
