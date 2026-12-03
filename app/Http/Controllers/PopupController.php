<?php

namespace App\Http\Controllers;

use App\Models\Popup;
use Illuminate\Http\Request;

class PopupController extends Controller
{
    public function index()
    {
        $popups = Popup::latest()->get();
        return view('admin.display_popups', compact('popups'));
    }

    public function create()
    {
        return view('admin.add_popup');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'link' => 'nullable|url|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
            'is_active' => 'nullable|boolean',
        ], [
            'image.required' => 'Please choose a popup image to upload.',
            'image.image' => 'The uploaded file must be a valid image.',
            'image.max' => 'The image file size must not exceed 10MB.',
        ]);

        if (!file_exists(public_path('popup'))) {
            mkdir(public_path('popup'), 0755, true);
        }

        $imgName = 'popup_' . time() . '_' . rand(1000, 9999) . '.' . $request->file('image')->extension();
        $request->file('image')->move(public_path('popup/'), $imgName);

        $isActive = $request->has('is_active') ? (bool) $request->input('is_active') : false;
        if ($isActive) {
            Popup::where('is_active', true)->update(['is_active' => false]);
        }

        Popup::create([
            'title' => $validated['title'] ?? null,
            'link' => $validated['link'] ?? null,
            'image' => $imgName,
            'is_active' => $isActive,
        ]);

        return redirect()->route('popups.index')->with('success', 'Popup uploaded successfully.');
    }

    public function edit(Popup $popup)
    {
        return view('admin.edit_popup', compact('popup'));
    }

    public function update(Request $request, Popup $popup)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'link' => 'nullable|url|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if (!file_exists(public_path('popup'))) {
                mkdir(public_path('popup'), 0755, true);
            }

            $existingImage = $popup->image;
            $imgName = 'popup_' . time() . '_' . rand(1000, 9999) . '.' . $request->file('image')->extension();
            $request->file('image')->move(public_path('popup/'), $imgName);
            $popup->image = $imgName;

            if (!empty($existingImage) && file_exists(public_path("popup/$existingImage"))) {
                @unlink(public_path("popup/$existingImage"));
            }
        }

        $isActive = $request->has('is_active') ? (bool) $request->input('is_active') : false;
        if ($isActive) {
            Popup::where('id', '!=', $popup->id)->where('is_active', true)->update(['is_active' => false]);
        }

        $popup->title = $validated['title'] ?? null;
        $popup->link = $validated['link'] ?? null;
        $popup->is_active = $isActive;
        $popup->save();

        return redirect()->route('popups.index')->with('success', 'Popup updated successfully.');
    }

    public function destroy(Popup $popup)
    {
        if (!empty($popup->image) && file_exists(public_path("popup/{$popup->image}"))) {
            @unlink(public_path("popup/{$popup->image}"));
        }

        $popup->delete();

        return redirect()->route('popups.index')->with('success', 'Popup deleted successfully.');
    }
}
