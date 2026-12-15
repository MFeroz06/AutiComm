@extends('layouts.app')

@section('title', 'M-CHAT-R Screening Result — AutiComm')
@section('header_title', 'M-CHAT-R Screening Result')
@section('header_subtitle', 'Completed on ' . \Carbon\Carbon::parse($screening->screeningDateTime)->format('d M Y, h:i A'))

@section('header_actions')
    <a href="{{ route('screening.index') }}"
       class="bg-[#2482B2] hover:bg-[#1C6C96] text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
        Back to Screenings
    </a>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    @php
        $badgeClasses = match($screening->riskLevel) {
            'Low Risk' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'Medium Risk' => 'bg-amber-100 text-amber-800 border-amber-200',
            default => 'bg-red-100 text-red-800 border-red-200',
        };

        $recommendation = match($screening->riskLevel) {
            'Low Risk' => 'Score 0–2 (Low Risk): No immediate follow-up required unless other developmental concerns arise. Re-screen at 24 months if your child is currently younger than 24 months.',
            'Medium Risk' => 'Score 3–7 (Medium Risk): Administer the M-CHAT-R Follow-Up interview with a healthcare professional or NGO specialist to clarify at-risk items and determine whether referral is needed.',
            default => 'Score 8–20 (High Risk): Immediate referral for diagnostic evaluation and early intervention services is strongly recommended. You may bypass the Follow-Up interview and consult a pediatrician or specialist directly.',
        };
    @endphp

    <!-- Score & Risk Summary Card -->
    <div class="bg-white border border-[#D6E6F2] rounded-2xl p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-[#E2EBF2]">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total M-CHAT-R Score</div>
                <div class="text-4xl font-extrabold text-slate-900 mt-1">
                    {{ $screening->totalScore }} <span class="text-lg font-medium text-slate-400">/ 20</span>
                </div>
            </div>

            <div class="px-4 py-2 rounded-xl border text-sm font-bold {{ $badgeClasses }}">
                {{ $screening->riskLevel }}
            </div>
        </div>

        <div class="pt-4">
            <h3 class="text-sm font-bold text-slate-900 mb-1">Clinical Recommendation</h3>
            <p class="text-sm text-slate-600 leading-relaxed">{{ $recommendation }}</p>
        </div>
    </div>

    <!-- Item-by-Item Breakdown -->
    <div class="bg-white border border-[#D6E6F2] rounded-2xl overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-[#E2EBF2]">
            <h3 class="text-base font-bold text-slate-900">Question-by-Question Breakdown</h3>
        </div>
        <div class="divide-y divide-[#E2EBF2]">
            @foreach($screening->responses->sortBy(fn($r) => $r->question->questionNumber ?? 0) as $resp)
                <div class="px-6 py-4 flex items-start justify-between gap-4">
                    <div class="text-sm text-slate-800">
                        <span class="font-bold text-[#2482B2] mr-1">Q{{ $resp->question->questionNumber }}.</span>
                        {{ $resp->question->questionText }}
                    </div>
                    <div class="shrink-0 flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-700">
                            {{ $resp->answer }}
                        </span>
                        @if($resp->itemScore > 0)
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-red-100 text-red-700">
                                +1 Risk
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700">
                                0
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection