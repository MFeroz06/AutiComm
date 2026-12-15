@extends('layouts.app')

@section('title', 'Dashboard — AutiComm')
@section('header_title', 'Dashboard')
@section('header_subtitle', 'Welcome back, ' . $user->name . ' (' . $user->role . ')')

@section('header_actions')
    @if ($user->isParent())
        <a href="{{ route('children.create') }}"
           class="bg-[#2482B2] hover:bg-[#1C6C96] text-white text-xs font-semibold px-4 py-2 rounded-lg shadow-sm transition">
            + Add Child Profile
        </a>
    @endif
@endsection

@section('content')
<div class="space-y-6">
    @if ($user->isParent())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white border border-[#E2EBF2] rounded-xl p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500">Registered Children</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total_children'] }}</p>
            </div>
            <div class="bg-white border border-[#E2EBF2] rounded-xl p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500">Completed M-CHAT-R Screenings</p>
                <p class="text-2xl font-bold text-[#2482B2] mt-1">{{ $stats['screened_children'] }}</p>
            </div>
            <div class="bg-white border border-[#E2EBF2] rounded-xl p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500">Eligible for M-CHAT-R (16–30 Mos)</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['eligible_children'] }}</p>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white border border-[#E2EBF2] rounded-xl p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500">Total Parents/Guardians</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total_parents'] }}</p>
            </div>
            <div class="bg-white border border-[#E2EBF2] rounded-xl p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500">Active Child Profiles</p>
                <p class="text-2xl font-bold text-[#2482B2] mt-1">{{ $stats['total_children'] }}</p>
            </div>
            <div class="bg-white border border-[#E2EBF2] rounded-xl p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500">High Risk Screenings</p>
                <p class="text-2xl font-bold text-red-600 mt-1">{{ $stats['high_risk_children'] }}</p>
            </div>
            <div class="bg-white border border-[#E2EBF2] rounded-xl p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500">Pending BPPOKU</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['pending_bppoku'] }}</p>
            </div>
        </div>
    @endif

    <div class="bg-white border border-[#E2EBF2] rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E2EBF2] flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-800">Child Profiles Overview</h2>
            <a href="{{ route('children.index') }}" class="text-xs font-semibold text-[#2482B2] hover:underline">
                Manage All Children &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F4F8FB] text-xs uppercase text-slate-500 border-b border-[#E2EBF2]">
                    <tr>
                        <th class="px-6 py-3">Child Name</th>
                        <th class="px-6 py-3">Age</th>
                        <th class="px-6 py-3">Gender</th>
                        <th class="px-6 py-3">Screening Status</th>
                        <th class="px-6 py-3">BPPOKU Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2EBF2]">
                    @forelse ($children as $child)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $child->full_name }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $child->ageInMonths() }} months</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $child->gender }}</td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-100 text-[#1B6B93]">
                                    {{ $child->screening_status }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $child->bppoku_status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">
                                No active child profiles yet. Click <strong>+ Add Child Profile</strong> to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection