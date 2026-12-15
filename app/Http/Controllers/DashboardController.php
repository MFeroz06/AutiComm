<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $stats = [
                'total_parents' => User::where('role', 'Parents/Guardian')->count(),
                'total_children' => Child::where('is_active', true)->count(),
                'high_risk_children' => Child::where('is_active', true)->where('screening_status', 'High Risk')->count(),
                'pending_bppoku' => Child::where('is_active', true)->where('bppoku_status', 'Pending')->count(),
            ];
            $children = Child::with('parent')->where('is_active', true)->latest()->take(10)->get();

            return view('dashboard.index', compact('user', 'stats', 'children'));
        }

        $children = Child::where('parent_id', $user->id)
            ->where('is_active', true)
            ->latest()
            ->get();

        $stats = [
            'total_children' => $children->count(),
            'screened_children' => $children->where('screening_status', '!=', 'Not Screened')->count(),
            'eligible_children' => $children->filter(fn ($c) => $c->ageInMonths() >= 16 && $c->ageInMonths() <= 30)->count(),
        ];

        return view('dashboard.index', compact('user', 'stats', 'children'));
    }
}