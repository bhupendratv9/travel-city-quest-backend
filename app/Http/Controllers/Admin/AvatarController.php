<?php

namespace App\Http\Controllers\Admin;

use App\Models\Avatar;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Services\UploadService;

class AvatarController extends Controller
{
    public function index()
    {
        $avatars = Avatar::latest()->paginate(10);

        return view('avatar.index', compact('avatars'));
    }

    public function create()
    {
        return view('avatar.create');
    }

    public function store(Request $request, UploadService $uploadService)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp'],
            'status' => ['required', 'boolean'],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {

            $imagePath = $uploadService->uploadWebp(
                $request->file('image'),
                'uploads/avatar',
                'avatar'
            );
        }

        Avatar::create([
            'name' => $request->name,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('avatar.index')
            ->with('success', 'Avatar created successfully.');
    }

    public function edit(Avatar $avatar)
    {
        return view('avatar.edit', compact('avatar'));
    }

    public function update(
        Request $request,
        Avatar $avatar,
        UploadService $uploadService
    ) {

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
            'status' => ['required', 'boolean'],
        ]);

        $imagePath = $avatar->image;

        if ($request->hasFile('image')) {

            /*
            |--------------------------------------------------------------------------
            | DELETE OLD IMAGE
            |--------------------------------------------------------------------------
            */

            if (
                $avatar->image &&
                File::exists(public_path($avatar->image))
            ) {

                File::delete(public_path($avatar->image));
            }

            /*
            |--------------------------------------------------------------------------
            | UPLOAD NEW IMAGE
            |--------------------------------------------------------------------------
            */

            $imagePath = $uploadService->uploadWebp(
                $request->file('image'),
                'uploads/avatar',
                'avatar'
            );
        }

        $avatar->update([
            'name' => $request->name,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('avatar.index')
            ->with('success', 'Avatar updated successfully.');
    }

    public function destroy(Avatar $avatar)
    {
        if (
            $avatar->image &&
            File::exists(public_path($avatar->image))
        ) {

            File::delete(public_path($avatar->image));
        }

        $avatar->delete();

        return redirect()
            ->route('avatar.index')
            ->with('success', 'Avatar deleted successfully.');
    }
}
