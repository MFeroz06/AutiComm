<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        abort_unless(Auth::user()->isAdmin(), 403, 'Access denied. NGO Administrator privileges required.');

        $users = User::with(['parentGuardian', 'ngoAdministrator'])->latest()->get();

        return view('users.index', compact('users'));
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot deactivate your own administrator account.');
        }

        $newStatus = $user->account_status === 'Active' ? 'Inactive' : 'Active';
        $user->update([
            'account_status' => $newStatus,
            'failed_login_attempts' => 0,
            'locked_until' => null,
        ]);

        return back()->with('success', "Account status for {$user->name} changed to {$newStatus}.");
    }
}