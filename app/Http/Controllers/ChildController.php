<?php

namespace App\Http\Controllers;

use App\Models\Child;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChildController extends Controller
{
    /**
     * Display list of registered children (Parent sees own children; NGO Admin sees all)
     */
    public function index(): View
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $children = Child::with('parent')->latest()->get();
        } else {
            $children = Child::where('parent_id', $user->id)
                ->latest()
                ->get();
        }

        return view('children.index', compact('children', 'user'));
    }

    /**
     * UC004: Show Add Child Profile form
     */
    public function create(): View
    {
        abort_unless(Auth::user()->isParent(), 403, 'Only Parents/Guardians can register a child profile.');

        $parent = Auth::user()->parentGuardian;

        return view('children.create', compact('parent'));
    }

    /**
     * UC004: Store new Child Profile (BR-M1-004)
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user->isParent(), 403);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'mykid_number' => ['nullable', 'string', 'max:20', 'unique:children,mykid_number'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:Male,Female'],
            'nationality' => ['required', 'string', 'max:50'],
            'education_category' => ['nullable', 'string', 'max:100'],
            'correspondence_address' => ['required', 'string'],
            'postcode' => ['required', 'string', 'max:10'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'medical_condition' => ['nullable', 'string'],
            'language_preference' => ['required', 'in:English,Bahasa Melayu'],
            'bppoku_status' => ['nullable', 'in:Not Applied,Pending,Approved'],
        ], [
            'date_of_birth.before' => 'Date of birth must be a valid past date.',
            'mykid_number.unique' => 'This MyKid number is already registered in the system.',
        ]);

        $child = Child::create([
            'parent_id' => $user->id,
            'full_name' => $validated['full_name'],
            'mykid_number' => $validated['mykid_number'] ?? null,
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'nationality' => $validated['nationality'],
            'education_category' => $validated['education_category'] ?? null,
            'correspondence_address' => $validated['correspondence_address'],
            'postcode' => $validated['postcode'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'medical_condition' => $validated['medical_condition'] ?? 'None',
            'language_preference' => $validated['language_preference'],
            'bppoku_status' => $validated['bppoku_status'] ?? 'Pending',
            'screening_status' => 'Not Screened',
            'is_active' => true,
        ]);

        $ageMonths = $child->ageInMonths();
        $eligibilityNote = ($ageMonths >= 16 && $ageMonths <= 30)
            ? "Child is {$ageMonths} months old and eligible for M-CHAT-R screening."
            : "Child is {$ageMonths} months old (standard M-CHAT-R target range is 16–30 months).";

        return redirect()->route('children.index')
            ->with('success', "Child profile for {$child->full_name} added successfully! {$eligibilityNote}");
    }

    /**
     * UC005: Show Edit Child Profile form
     */
    public function edit(Child $child): View
    {
        $this->authorizeChildAccess($child);

        return view('children.edit', compact('child'));
    }

    /**
     * UC005: Update Child Profile
     */
    public function update(Request $request, Child $child): RedirectResponse
    {
        $this->authorizeChildAccess($child);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'mykid_number' => ['nullable', 'string', 'max:20', 'unique:children,mykid_number,' . $child->id],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:Male,Female'],
            'nationality' => ['required', 'string', 'max:50'],
            'education_category' => ['nullable', 'string', 'max:100'],
            'correspondence_address' => ['required', 'string'],
            'postcode' => ['required', 'string', 'max:10'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'medical_condition' => ['nullable', 'string'],
            'language_preference' => ['required', 'in:English,Bahasa Melayu'],
            'bppoku_status' => ['nullable', 'in:Not Applied,Pending,Approved'],
        ]);

        $child->update($validated);

        return redirect()->route('children.index')
            ->with('success', "Child profile for {$child->full_name} has been updated.");
    }

    /**
     * BR-M1-005: Soft-deactivate Child Profile (preserves historical records)
     */
    public function deactivate(Child $child): RedirectResponse
    {
        $this->authorizeChildAccess($child);

        $child->update(['is_active' => false]);

        return redirect()->route('children.index')
            ->with('success', "Child profile for {$child->full_name} has been deactivated.");
    }

    /**
     * Reactivate a deactivated Child Profile
     */
    public function activate(Child $child): RedirectResponse
    {
        $this->authorizeChildAccess($child);

        $child->update(['is_active' => true]);

        return redirect()->route('children.index')
            ->with('success', "Child profile for {$child->full_name} has been reactivated.");
    }

    private function authorizeChildAccess(Child $child): void
    {
        $user = Auth::user();
        if (! $user->isAdmin() && $child->parent_id !== $user->id) {
            abort(403, 'Unauthorized access to this child profile.');
        }
    }
}