@extends('layouts.app')

@section('title', "M-CHAT-R Screening (Page {$page} of 4) — AutiComm")
@section('header_title', "M-CHAT-R Questionnaire — Page {$page} of 4")
@section('header_subtitle', 'Please answer Yes or No based on how your child usually behaves')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Progress Bar -->
    <div class="bg-white border border-[#D6E6F2] rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between text-xs font-semibold text-slate-600 mb-2">
            <span>Step {{ $page }} of 4 (Questions {{ ($page - 1) * 5 + 1 }}–{{ $page * 5 }} of 20)</span>
            <span>{{ $page * 25 }}% Complete</span>
        </div>
        <div class="w-full bg-[#E2EBF2] h-2.5 rounded-full overflow-hidden">
            <div class="bg-[#2482B2] h-full transition-all duration-300" style="width: {{ $page * 25 }}%"></div>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-xl text-sm">
            Please answer all 5 questions on this page before proceeding.
        </div>
    @endif

    <form method="POST" action="{{ route('screening.storePage', ['screeningID' => $screening->screeningID, 'page' => $page]) }}" class="space-y-4">
        @csrf

        @foreach($questions as $q)
            @php
                $selected = old("answers.{$q->questionID}", $existingAnswers[$q->questionID] ?? null);
            @endphp
            <div class="bg-white border border-[#D6E6F2] rounded-2xl p-6 shadow-sm">
                <div class="flex items-start gap-3">
                    <span class="w-7 h-7 rounded-lg bg-[#EAF3FA] text-[#1B6B93] font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                        {{ $q->questionNumber }}
                    </span>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-slate-900 leading-relaxed mb-4">
                            {{ $q->questionText }}
                        </p>

                        <div class="flex gap-4">
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="answers[{{ $q->questionID }}]" value="Yes" class="peer sr-only" {{ $selected === 'Yes' ? 'checked' : '' }} required>
                                <div class="text-center py-2.5 px-4 rounded-xl border border-[#CBDCE9] text-sm font-semibold text-slate-700 peer-checked:bg-[#2482B2] peer-checked:text-white peer-checked:border-[#2482B2] transition">
                                    Yes
                                </div>
                            </label>

                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="answers[{{ $q->questionID }}]" value="No" class="peer sr-only" {{ $selected === 'No' ? 'checked' : '' }} required>
                                <div class="text-center py-2.5 px-4 rounded-xl border border-[#CBDCE9] text-sm font-semibold text-slate-700 peer-checked:bg-[#2482B2] peer-checked:text-white peer-checked:border-[#2482B2] transition">
                                    No
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="flex items-center justify-between pt-2">
            @if($page > 1)
                <a href="{{ route('screening.page', ['screeningID' => $screening->screeningID, 'page' => $page - 1]) }}"
                   class="px-5 py-2.5 rounded-xl border border-[#CBDCE9] bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">
                    &larr; Previous Page
                </a>
            @else
                <a href="{{ route('screening.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-[#CBDCE9] bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">
                    Save &amp; Exit
                </a>
            @endif

            <button type="submit"
                    class="bg-[#2482B2] hover:bg-[#1C6C96] text-white font-semibold text-sm px-6 py-2.5 rounded-xl shadow-sm transition">
                {{ $page < 4 ? 'Save & Next Page →' : 'Submit Screening & View Results' }}
            </button>
        </div>
    </form>
</div>
@endsection