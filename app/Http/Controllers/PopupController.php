<?php

namespace App\Http\Controllers;

use App\Models\Popup;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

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
        $validated = $this->validatePopup($request, true);
        $imgName = $this->storePopupImage($request->file('image'));

        $isActive = $request->boolean('is_active');
        if ($isActive) {
            Popup::where('is_active', true)->update(['is_active' => false]);
        }

        Popup::create([
            'title' => $validated['title'] ?? null,
            'link' => $validated['link'] ?? null,
            'pc_width' => $validated['pc_width'] ?? 600,
            'pc_height' => $validated['pc_height'] ?? null,
            'mobile_width' => $validated['mobile_width'] ?? 340,
            'mobile_height' => $validated['mobile_height'] ?? null,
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
        $validated = $this->validatePopup($request, false);

        if ($request->hasFile('image')) {
            $existingImage = $popup->image;
            $popup->image = $this->storePopupImage($request->file('image'));
            $this->deletePopupImage($existingImage);
        }

        $isActive = $request->boolean('is_active');
        if ($isActive) {
            Popup::where('id', '!=', $popup->id)->where('is_active', true)->update(['is_active' => false]);
        }

        $popup->title = $validated['title'] ?? null;
        $popup->link = $validated['link'] ?? null;
        $popup->pc_width = $validated['pc_width'] ?? 600;
        $popup->pc_height = $validated['pc_height'] ?? null;
        $popup->mobile_width = $validated['mobile_width'] ?? 340;
        $popup->mobile_height = $validated['mobile_height'] ?? null;
        $popup->is_active = $isActive;
        $popup->save();

        return redirect()->route('popups.index')->with('success', 'Popup updated successfully.');
    }

    public function destroy(Popup $popup)
    {
        $this->deletePopupImage($popup->image);
        $popup->delete();

        return redirect()->route('popups.index')->with('success', 'Popup deleted successfully.');
    }

    private function validatePopup(Request $request, bool $imageRequired): array
    {
        $imageRule = $imageRequired
            ? 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240'
            : 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240';

        return $request->validate([
            'title' => 'nullable|string|max:255',
            'link' => 'nullable|url|max:255',
            'image' => $imageRule,
            'pc_width' => 'nullable|integer|min:120|max:1600',
            'pc_height' => 'nullable|integer|min:120|max:1400',
            'mobile_width' => 'nullable|integer|min:120|max:800',
            'mobile_height' => 'nullable|integer|min:120|max:1200',
            'is_active' => 'nullable|boolean',
        ], [
            'image.required' => 'Please choose a popup image to upload.',
            'image.image' => 'The uploaded file must be a valid image.',
            'image.max' => 'The image file size must not exceed 10MB.',
        ]);
    }

    private function storePopupImage(UploadedFile $image): string
    {
        $dir = public_path('popup');
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }

        $imgName = 'popup_' . time() . '_' . rand(1000, 9999) . '.' . $image->extension();
        $image->move($dir, $imgName);

        return $imgName;
    }

    private function deletePopupImage(?string $fileName): void
    {
        if (empty($fileName)) {
            return;
        }

        $path = public_path('popup/' . $fileName);
        if (file_exists($path)) {
            @unlink($path);
        }
    }
}
