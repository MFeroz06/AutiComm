<<<<<<< HEAD
﻿@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Write your module HTML here --}}
</div>
@endsection
=======
@extends('layouts.app')

@section('title', 'M-CHAT-R Screening — AutiComm')
@section('header_title', 'M-CHAT-R Early Screening')
@section('header_subtitle', 'Modified Checklist for Autism in Toddlers, Revised (20 Questions across 4 Pages)')

@section('header_actions')
    @if(auth()->check() && in_array(strtolower(auth()->user()->role ?? ''), ['ngo admin', 'ngo administrator', 'admin']))
        <a href="{{ route('screening.questions.index') }}"
           class="bg-[#2482B2] hover:bg-[#1C6C96] text-white text-xs font-semibold px-4 py-2 rounded-lg shadow-sm transition">
            Manage Question Bank (Admin)
        </a>
    @endif
@endsection


@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Start / Resume Screening Card -->
    <div class="bg-white border border-[#D6E6F2] rounded-2xl p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-900 mb-1">Start or Resume Screening</h2>
        <p class="text-sm text-slate-600 mb-4">
            Select a child profile below to begin a new 20-question M-CHAT-R assessment or resume an incomplete session.
        </p>

        <form method="POST" action="{{ route('screening.start') }}" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
            @csrf
            <div class="flex-1">
                <label for="childID" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">
                    Select Child Profile
                </label>
                <select name="childID" id="childID" required
                        class="w-full rounded-xl border border-[#CBDCE9] bg-[#F8FBFE] px-4 py-2.5 text-sm text-slate-800 focus:border-[#2482B2] focus:outline-none">
                    @foreach($children as $child)
                        <option value="{{ $child->childID }}">
                            {{ $child->fullName ?? 'Child #' . $child->childID }} ({{ $child->screeningStatus ?? 'Ready' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                    class="bg-[#2482B2] hover:bg-[#1C6C96] text-white font-semibold text-sm px-6 py-2.5 rounded-xl shadow-sm transition">
                Begin Screening &rarr;
            </button>
        </form>
    </div>

    <!-- Past & Incomplete Screenings Table -->
    <div class="bg-white border border-[#D6E6F2] rounded-2xl overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-[#E2EBF2] flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Screening History</h3>
            <span class="text-xs font-semibold text-slate-500">{{ $screenings->count() }} record(s)</span>
        </div>

        @if($screenings->isEmpty())
            <div class="p-8 text-center text-sm text-slate-500">
                No screening sessions recorded yet. Select a child above to start your first M-CHAT-R assessment.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#F4F8FB] text-xs uppercase text-slate-500 border-b border-[#E2EBF2]">
                        <tr>
                            <th class="px-6 py-3">ID</th>
                            <th class="px-6 py-3">Child ID</th>
                            <th class="px-6 py-3">Date &amp; Time</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Score</th>
                            <th class="px-6 py-3">Risk Level</th>
                            <th class="px-6 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2EBF2]">
                        @foreach($screenings as $item)
                            <tr class="hover:bg-[#F9FCFF]">
                                <td class="px-6 py-3.5 font-semibold text-slate-800">#{{ $item->screeningID }}</td>
                                <td class="px-6 py-3.5 text-slate-600">Child #{{ $item->childID }}</td>
                                <td class="px-6 py-3.5 text-slate-600">
                                    {{ \Carbon\Carbon::parse($item->screeningDateTime)->format('d M Y, h:i A') }}
                                </td>
                                <td class="px-6 py-3.5">
                                    @if($item->screeningStatus === 'Completed')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                            Completed
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            Incomplete
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 font-bold text-slate-800">
                                    {{ $item->screeningStatus === 'Completed' ? $item->totalScore . ' / 20' : '—' }}
                                </td>
                                <td class="px-6 py-3.5">
                                    @if($item->riskLevel === 'Low Risk')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Low Risk</span>
                                    @elseif($item->riskLevel === 'Medium Risk')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Medium Risk</span>
                                    @elseif($item->riskLevel === 'High Risk')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800">High Risk</span>
                                    @else
                                        <span class="text-slate-400 text-xs">Pending</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    @if($item->screeningStatus === 'Completed')
                                        <a href="{{ route('screening.result', $item->screeningID) }}"
                                           class="text-[#2482B2] hover:underline font-semibold text-xs">
                                            View Result
                                        </a>
                                    @else
                                        <a href="{{ route('screening.page', ['screeningID' => $item->screeningID, 'page' => 1]) }}"
                                           class="text-amber-700 hover:underline font-semibold text-xs">
                                            Resume &rarr;
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
>>>>>>> yuan
