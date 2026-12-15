<?php

namespace App\Http\Controllers;

use App\Models\AacButton;
use App\Models\AacCategory;
use App\Models\Child;
use App\Models\CommunicationLog;
use App\Models\EmergencyAlert;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class AacBoardController extends Controller
{
    /**
     * UC011: Display the AAC Child Mode communication board.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (!$user || !$user->isParent()) {
            return redirect('/dashboard')
                ->with('error', 'Only Parents/Guardians can launch AAC Child Mode.');
        }

        // BR-M5-01: A registered active child profile is required before using Child Mode
        $children = Child::where('parent_id', $user->id)
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();

        if ($children->isEmpty()) {
            return redirect()->route('children.create')
                ->with('error', 'Please register a child profile first before entering AAC Child Mode.');
        }

        $selectedChildId = (int) ($request->query('child_id') ?? session('aac_active_child_id') ?? $children->first()->id);
        $activeChild = $children->firstWhere('id', $selectedChildId) ?? $children->first();
        session(['aac_active_child_id' => $activeChild->id]);

        try {
            $categories = AacCategory::orderBy('id')->get();
            $selectedCategoryId = $request->query('category_id');

            $buttonsQuery = AacButton::with('category')
                ->where(function ($q) use ($user) {
                    $q->where('is_default', true)
                      ->orWhere('parent_id', $user->id);
                })
                ->orderByDesc('is_emergency')
                ->orderBy('id');

            if ($selectedCategoryId && $selectedCategoryId !== 'all') {
                $buttonsQuery->where('category_id', (int) $selectedCategoryId);
            }

            $buttons = $buttonsQuery->get();

            // Separate quick-access Emergency SOS button so it is always reachable in 1 tap (US009 / BR-M5-07)
            $emergencyButton = AacButton::where('is_emergency', true)
                ->where(function ($q) use ($user) {
                    $q->where('is_default', true)
                      ->orWhere('parent_id', $user->id);
                })
                ->first();

            $loadError = null;
        } catch (Throwable $e) {
            // US011 Exception Flow: Unable to load tiles
            $categories = collect();
            $buttons = collect();
            $emergencyButton = null;
            $selectedCategoryId = 'all';
            $loadError = 'Unable to load tiles. Please try again.';
        }

        return view('aac.child', [
            'children' => $children,
            'activeChild' => $activeChild,
            'categories' => $categories,
            'buttons' => $buttons,
            'emergencyButton' => $emergencyButton,
            'selectedCategoryId' => $selectedCategoryId ?: 'all',
            'loadError' => $loadError,
        ]);
    }

    /**
     * AJAX/JSON endpoint matching CommunicationHandler::getTiles(childId, category).
     */
    public function getTiles(Request $request): JsonResponse
    {
        $user = Auth::user();

        if (!$user || !$user->isParent()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access.'], 403);
        }

        $childId = (int) $request->query('child_id', session('aac_active_child_id'));
        $child = Child::where('id', $childId)
            ->where('parent_id', $user->id)
            ->where('is_active', true)
            ->first();

        if (!$child) {
            return response()->json(['success' => false, 'message' => 'Child profile not found.'], 404);
        }

        try {
            $category = $request->query('category', 'all');

            $query = AacButton::with('category')
                ->where(function ($q) use ($user) {
                    $q->where('is_default', true)
                      ->orWhere('parent_id', $user->id);
                })
                ->orderBy('id');

            if ($category !== 'all' && $category !== '') {
                if (is_numeric($category)) {
                    $query->where('category_id', (int) $category);
                } else {
                    $query->whereHas('category', fn ($q) => $q->where('category_name', $category));
                }
            }

            $tiles = $query->get()->map(fn (AacButton $btn) => [
                'id' => $btn->id,
                'label' => $btn->button_label,
                'category_id' => $btn->category_id,
                'category_name' => $btn->category?->category_name,
                'image_path' => $btn->image_path,
                'is_image_file' => str_contains($btn->image_path, '/'),
                'image_url' => str_contains($btn->image_path, '/') ? asset('storage/' . $btn->image_path) : null,
                'has_audio' => !empty($btn->audio_path),
                'audio_url' => !empty($btn->audio_path) ? asset('storage/' . $btn->audio_path) : null,
                'is_emergency' => $btn->is_emergency,
                'is_default' => $btn->is_default,
            ]);

            return response()->json([
                'success' => true,
                'tiles' => $tiles,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to load tiles. Please try again.',
            ], 500);
        }
    }

    /**
     * UC011 & UC009: Log a child's tile tap, return audio info, and trigger Emergency Alert if is_emergency = true.
     */
    public function tapTile(Request $request): JsonResponse
    {
        $user = Auth::user();

        if (!$user || !$user->isParent()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access.'], 403);
        }

        $validated = $request->validate([
            'child_id' => ['required', 'integer'],
            'button_id' => ['required', 'integer'],
        ]);

        $child = Child::where('id', $validated['child_id'])
            ->where('parent_id', $user->id)
            ->where('is_active', true)
            ->first();

        if (!$child) {
            return response()->json([
                'success' => false,
                'message' => 'Failed: Linked child or parent account not found.',
            ], 404);
        }

        $button = AacButton::with('category')
            ->where('id', $validated['button_id'])
            ->where(function ($q) use ($user) {
                $q->where('is_default', true)
                  ->orWhere('parent_id', $user->id);
            })
            ->first();

        if (!$button) {
            return response()->json([
                'success' => false,
                'message' => 'Communication tile not found.',
            ], 404);
        }

        $hasAudio = !empty($button->audio_path);
        $audioUrl = $hasAudio ? asset('storage/' . $button->audio_path) : null;

        try {
            $emergencySent = false;

            DB::transaction(function () use ($child, $button, &$emergencySent) {
                // T5-E03 / BR-M5-06: Record every button tap in communication_logs
                CommunicationLog::create([
                    'child_id' => $child->id,
                    'button_id' => $button->id,
                    'log_date' => now()->toDateString(),
                    'timestamp' => now(),
                    'selected_card' => $button->button_label,
                    'emotion_tag' => $button->category?->category_name,
                    'usage_frequency' => 1,
                ]);

                // T5-E04 / BR-M5-07 / UC009: Only the emergency button creates an EmergencyAlert & Notification
                if ($button->is_emergency) {
                    if (!$child->parent_id) {
                        throw new \RuntimeException('No linked parent/guardian account found.');
                    }

                    $alert = EmergencyAlert::create([
                        'child_id' => $child->id,
                        'parent_id' => $child->parent_id,
                        'alert_datetime' => now(),
                    ]);

                    Notification::create([
                        'parent_id' => $child->parent_id,
                        'screening_id' => null, // Mutually exclusive source (BR-M3-04)
                        'alert_id' => $alert->id,
                        'message' => "EMERGENCY ALERT: {$child->full_name} tapped the Emergency SOS button in AAC Child Mode.",
                        'created_datetime' => now(),
                        'delivery_status' => 'Delivered',
                        'is_read' => false,
                    ]);

                    $emergencySent = true;
                }
            });

            // US011 Alternative Flow 2: Show label with "Audio not available" when no audio file exists
            $statusMessage = $emergencySent
                ? "Emergency alert sent to {$child->full_name}'s parent/guardian!"
                : ($hasAudio ? $button->button_label : "{$button->button_label} — Audio not available");

            return response()->json([
                'success' => true,
                'label' => $button->button_label,
                'category' => $button->category?->category_name,
                'has_audio' => $hasAudio,
                'audio_url' => $audioUrl,
                'is_emergency' => $button->is_emergency,
                'emergency_sent' => $emergencySent,
                'message' => $statusMessage,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'is_emergency' => $button->is_emergency,
                'message' => $button->is_emergency
                    ? 'Failed to send emergency alert. Please try again.'
                    : 'Unable to record communication tap. Please try again.',
            ], 500);
        }
    }
}