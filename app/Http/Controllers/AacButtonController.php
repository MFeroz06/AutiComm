<?php

namespace App\Http\Controllers;

use App\Models\AacButton;
use App\Models\AacCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class AacButtonController extends Controller
{
    /**
     * UC012: Display the Parent-Only AAC Button Customization page.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (!$user || !$user->isParent()) {
            return redirect('/dashboard')
                ->with('error', 'Access denied. Only Parents/Guardians can customize AAC buttons.');
        }

        $categories = AacCategory::orderBy('id')->get();
        $selectedCategoryId = $request->query('category_id', 'all');

        $customButtonsQuery = AacButton::with('category')
            ->where('parent_id', $user->id)
            ->where('is_default', false)
            ->latest();

        $defaultButtonsQuery = AacButton::with('category')
            ->where('is_default', true)
            ->orderBy('category_id')
            ->orderBy('id');

        if ($selectedCategoryId !== 'all' && is_numeric($selectedCategoryId)) {
            $customButtonsQuery->where('category_id', (int) $selectedCategoryId);
            $defaultButtonsQuery->where('category_id', (int) $selectedCategoryId);
        }

        return view('aac.customize', [
            'categories' => $categories,
            'customButtons' => $customButtonsQuery->get(),
            'defaultButtons' => $defaultButtonsQuery->get(),
            'selectedCategoryId' => $selectedCategoryId,
        ]);
    }

    /**
     * UC012: Add a new custom AAC communication button.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (!$user || !$user->isParent()) {
            return redirect('/dashboard')
                ->with('error', 'Access denied. Only Parents/Guardians can add AAC buttons.');
        }

        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:aac_categories,id'],
            'button_label' => ['required', 'string', 'max:20'],
            'icon_emoji' => ['nullable', 'string', 'max:20'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'audio_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,webm', 'max:5120'],
            'audio_duration' => ['nullable', 'numeric', 'max:10.5'],
            'is_emergency' => ['nullable', 'boolean'],
        ], [
            'category_id.required' => 'Please select an AAC category.',
            'button_label.required' => 'Please enter a button label.',
            'button_label.max' => 'Button label must not exceed 20 characters.',
            'image_file.image' => 'Uploaded icon must be a valid image file.',
            'image_file.mimes' => 'Icon image must be in JPG or PNG format.',
            'image_file.max' => 'Icon image size must not exceed 2 MB.',
            'audio_file.mimes' => 'Audio must be in MP3, WAV, OGG, M4A, or WebM format.',
            'audio_file.max' => 'Audio file size must not exceed 5 MB.',
            'audio_duration.max' => 'Custom audio must not exceed 10 seconds.',
        ]);

        $emoji = trim((string) ($validated['icon_emoji'] ?? ''));

        if (!$request->hasFile('image_file') && $emoji === '') {
            return back()
                ->withInput()
                ->withErrors(['icon_emoji' => 'Please pick an emoji or upload a JPG/PNG image (max 2 MB).']);
        }

        $storedImagePath = null;
        $storedAudioPath = null;

        try {
            if ($request->hasFile('image_file')) {
                $storedImagePath = $request->file('image_file')->store('aac/images', 'public');
                $imagePath = $storedImagePath;
            } else {
                $imagePath = $emoji;
            }

            if ($request->hasFile('audio_file')) {
                $storedAudioPath = $request->file('audio_file')->store('aac/audio', 'public');
            }

            AacButton::create([
                'parent_id' => $user->id,
                'category_id' => (int) $validated['category_id'],
                'button_label' => trim($validated['button_label']),
                'image_path' => $imagePath,
                'audio_path' => $storedAudioPath,
                'is_emergency' => $request->boolean('is_emergency'),
                'is_default' => false,
            ]);

            return redirect()->route('aac.customize')
                ->with('success', 'Custom AAC button "' . trim($validated['button_label']) . '" added successfully.');
        } catch (Throwable $e) {
            if ($storedImagePath) {
                Storage::disk('public')->delete($storedImagePath);
            }
            if ($storedAudioPath) {
                Storage::disk('public')->delete($storedAudioPath);
            }

            return back()
                ->withInput()
                ->with('error', 'Failed to save custom AAC button. Please try again.');
        }
    }

    /**
     * UC012: Update an existing parent-created AAC communication button.
     */
    public function update(Request $request, AacButton $button): RedirectResponse
    {
        $user = Auth::user();

        if (!$user || !$user->isParent()) {
            return redirect('/dashboard')
                ->with('error', 'Access denied. Only Parents/Guardians can edit AAC buttons.');
        }

        // BR-M5-03: Default system buttons cannot be modified
        if ($button->is_default || (int) $button->parent_id !== (int) $user->id) {
            return redirect()->route('aac.customize')
                ->with('error', 'System default buttons cannot be edited.');
        }

        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:aac_categories,id'],
            'button_label' => ['required', 'string', 'max:20'],
            'icon_emoji' => ['nullable', 'string', 'max:20'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'audio_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,webm', 'max:5120'],
            'audio_duration' => ['nullable', 'numeric', 'max:10.5'],
            'is_emergency' => ['nullable', 'boolean'],
            'remove_audio' => ['nullable', 'boolean'],
        ], [
            'category_id.required' => 'Please select an AAC category.',
            'button_label.required' => 'Please enter a button label.',
            'button_label.max' => 'Button label must not exceed 20 characters.',
            'image_file.image' => 'Uploaded icon must be a valid image file.',
            'image_file.mimes' => 'Icon image must be in JPG or PNG format.',
            'image_file.max' => 'Icon image size must not exceed 2 MB.',
            'audio_file.mimes' => 'Audio must be in MP3, WAV, OGG, M4A, or WebM format.',
            'audio_file.max' => 'Audio file size must not exceed 5 MB.',
            'audio_duration.max' => 'Custom audio must not exceed 10 seconds.',
        ]);

        $newImagePath = $button->image_path;
        $newAudioPath = $button->audio_path;
        $uploadedNewImage = null;
        $uploadedNewAudio = null;

        try {
            $emoji = trim((string) ($validated['icon_emoji'] ?? ''));

            if ($request->hasFile('image_file')) {
                $uploadedNewImage = $request->file('image_file')->store('aac/images', 'public');
                $newImagePath = $uploadedNewImage;
            } elseif ($emoji !== '') {
                $newImagePath = $emoji;
            }

            if ($request->hasFile('audio_file')) {
                $uploadedNewAudio = $request->file('audio_file')->store('aac/audio', 'public');
                $newAudioPath = $uploadedNewAudio;
            } elseif ($request->boolean('remove_audio')) {
                $newAudioPath = null;
            }

            $oldImagePath = $button->image_path;
            $oldAudioPath = $button->audio_path;

            $button->update([
                'category_id' => (int) $validated['category_id'],
                'button_label' => trim($validated['button_label']),
                'image_path' => $newImagePath,
                'audio_path' => $newAudioPath,
                'is_emergency' => $request->boolean('is_emergency'),
            ]);

            // Remove old replaced image/audio files from public storage
            if ($oldImagePath !== $newImagePath && str_contains($oldImagePath, '/')) {
                Storage::disk('public')->delete($oldImagePath);
            }
            if ($oldAudioPath && $oldAudioPath !== $newAudioPath) {
                Storage::disk('public')->delete($oldAudioPath);
            }

            return redirect()->route('aac.customize')
                ->with('success', 'Custom AAC button "' . $button->button_label . '" updated successfully.');
        } catch (Throwable $e) {
            if ($uploadedNewImage) {
                Storage::disk('public')->delete($uploadedNewImage);
            }
            if ($uploadedNewAudio) {
                Storage::disk('public')->delete($uploadedNewAudio);
            }

            return back()
                ->withInput()
                ->with('error', 'Failed to update AAC button. Please try again.');
        }
    }

    /**
     * UC012: Delete a parent-created AAC communication button.
     */
    public function destroy(AacButton $button): RedirectResponse
    {
        $user = Auth::user();

        if (!$user || !$user->isParent()) {
            return redirect('/dashboard')
                ->with('error', 'Access denied. Only Parents/Guardians can delete AAC buttons.');
        }

        // BR-M5-03: System default communication buttons cannot be deleted
        if ($button->is_default || (int) $button->parent_id !== (int) $user->id) {
            return redirect()->route('aac.customize')
                ->with('error', 'Default system buttons cannot be deleted.');
        }

        $label = $button->button_label;
        $imagePath = $button->image_path;
        $audioPath = $button->audio_path;

        $button->delete();

        if (str_contains($imagePath, '/')) {
            Storage::disk('public')->delete($imagePath);
        }
        if ($audioPath) {
            Storage::disk('public')->delete($audioPath);
        }

        return redirect()->route('aac.customize')
            ->with('success', 'Custom AAC button "' . $label . '" has been deleted.');
    }
}