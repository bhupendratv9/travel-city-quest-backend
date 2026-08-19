<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Services\UploadService;

class BadgeController extends Controller
{
    public function index()
    {
        $badges = Badge::orderBy('tier')->paginate(12);

        return view('badge.index', compact('badges'));
    }

    public function create()
    {
        return view('badge.create');
    }

    public function store(Request $request, UploadService $uploadService)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tier' => ['required', 'integer'],
            'min_points' => ['required', 'integer'],
            'max_points' => ['nullable', 'integer'],
            'icon' => ['required', 'image', 'mimes:jpg,jpeg,png,webp'],
            'status' => ['required', 'boolean'],
        ]);

        $iconPath = null;

        if ($request->hasFile('icon')) {

            $iconPath = $uploadService->uploadWebp(
                $request->file('icon'),
                'uploads/badge',
                'badge'
            );
        }

        Badge::create([
            'name' => $request->name,
            'tier' => $request->tier,
            'min_points' => $request->min_points,
            'max_points' => $request->max_points,
            'icon' => $iconPath,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('badge.index')
            ->with('success', 'Badge created successfully.');
    }

    public function edit(Badge $badge)
    {
        return view('badge.edit', compact('badge'));
    }

    public function update(
        Request $request,
        Badge $badge,
        UploadService $uploadService
    ) {

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tier' => ['required', 'integer'],
            'min_points' => ['required', 'integer'],
            'max_points' => ['nullable', 'integer'],
            'icon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
            'status' => ['required', 'boolean'],
        ]);

        $iconPath = $badge->icon;

        if ($request->hasFile('icon')) {

            if (
                $badge->icon &&
                File::exists(public_path($badge->icon))
            ) {

                File::delete(public_path($badge->icon));
            }

            $iconPath = $uploadService->uploadWebp(
                $request->file('icon'),
                'uploads/badge',
                'badge'
            );
        }

        $badge->update([
            'name' => $request->name,
            'tier' => $request->tier,
            'min_points' => $request->min_points,
            'max_points' => $request->max_points,
            'icon' => $iconPath,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('badge.index')
            ->with('success', 'Badge updated successfully.');
    }

    public function destroy(Badge $badge)
    {
        if (
            $badge->icon &&
            File::exists(public_path($badge->icon))
        ) {

            File::delete(public_path($badge->icon));
        }

        $badge->delete();

        return redirect()
            ->route('badge.index')
            ->with('success', 'Badge deleted successfully.');
    }
}
