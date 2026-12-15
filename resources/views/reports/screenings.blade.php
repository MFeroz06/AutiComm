@extends('layouts.app')

@section('content')
@php
    $isNgoAdmin = $isAdmin ?? (auth()->check() && auth()->user()->role === 'NGO Administrator');
    $lowRiskCount = $riskCounts['Low Risk'] ?? 0;
    $mediumRiskCount = $riskCounts['Medium Risk'] ?? 0;
    $highRiskCount = $riskCounts['High Risk'] ?? 0;

    $latestChildScreening = $screenings->first();
    $latestRisk = $latestChildScreening?->risk_level ?? 'Not Screened';
    $riskAccentBorder = match ($latestRisk) {
        'High Risk' => 'border-l-[#E07A5F]',
        'Medium Risk' => 'border-l-[#D49A42]',
        'Low Risk' => 'border-l-[#5E9C76]',
        default => 'border-l-slate-400',
    };
    $riskTextColor = match ($latestRisk) {
        'High Risk' => 'text-[#E07A5F]',
        'Medium Risk' => 'text-[#D49A42]',
        'Low Risk' => 'text-[#5E9C76]',
        default => 'text-slate-700',
    };
@endphp

<div class="min-h-screen bg-[#F4F7FA] text-slate-800 pb-12">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">

        {{-- ==================== HEADER BAR ==================== --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                    {{ $isNgoAdmin ? 'M-CHAT-R Screening Overview' : 'My Child M-CHAT-R Screening Summary' }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    {{ $isNgoAdmin
                        ? 'Aggregate autism risk distribution and clinical screening records across registered children.'
                        : 'Personal M-CHAT-R developmental screening result, clinical remarks, and recommended follow-up steps.' }}
                </p>
            </div>

            <a href="{{ route('reports.index') }}"
               class="inline-flex items-center justify-center bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl px-4 py-2.5 shadow-2xs transition">
                &larr; Back to Child Reports
            </a>
        </div>

        @if ($isNgoAdmin)
            {{-- ===================================================================== --}}
            {{-- NGO ADMINISTRATOR VIEW: AGGREGATE RISK CARDS + ALL CHILDREN TABLE     --}}
            {{-- ===================================================================== --}}
            <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 border-l-4 border-l-[#5E9C76] p-6 shadow-2xs">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Low Risk</div>
                    <div class="text-3xl font-bold text-[#5E9C76] mt-2">{{ $lowRiskCount }}</div>
                    <div class="text-xs text-slate-400 mt-1">Score 0 &ndash; 2 (Routine surveillance)</div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 border-l-4 border-l-[#D49A42] p-6 shadow-2xs">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Medium Risk</div>
                    <div class="text-3xl font-bold text-[#D49A42] mt-2">{{ $mediumRiskCount }}</div>
                    <div class="text-xs text-slate-400 mt-1">Score 3 &ndash; 7 (Follow-up interview)</div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 border-l-4 border-l-[#E07A5F] p-6 shadow-2xs">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400">High Risk</div>
                    <div class="text-3xl font-bold text-[#E07A5F] mt-2">{{ $highRiskCount }}</div>
                    <div class="text-xs text-slate-400 mt-1">Score 8 &ndash; 20 (Immediate referral)</div>
                </div>
            </section>

            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-base font-bold text-slate-900">Completed &amp; Recorded Screenings</h2>
                    <span class="text-xs text-slate-400">{{ $screenings->count() }} {{ Str::plural('record', $screenings->count()) }}</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="py-3 px-6">Child</th>
                                <th class="py-3 px-4">Assessment Date</th>
                                <th class="py-3 px-4">Score</th>
                                <th class="py-3 px-4">Risk Level</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-6">Clinical Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse ($screenings as $screening)
                                @php
                                    $badgeClass = match ($screening->risk_level) {
                                        'High Risk' => 'bg-[#FDF3F0] text-[#E07A5F]',
                                        'Medium Risk' => 'bg-[#FDF8EF] text-[#D49A42]',
                                        'Low Risk' => 'bg-[#EFF7F2] text-[#5E9C76]',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-4 px-6 font-bold text-slate-900">
                                        {{ $screening->child?->full_name ?? 'Unknown Child' }}
                                    </td>
                                    <td class="py-4 px-4 text-slate-500">
                                        {{ $screening->screening_datetime ? \Carbon\Carbon::parse($screening->screening_datetime)->format('d M Y') : 'N/A' }}
                                    </td>
                                    <td class="py-4 px-4 font-bold text-slate-900">
                                        {{ $screening->total_score }} / 20
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $badgeClass }}">
                                            {{ $screening->risk_level }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-slate-600">
                                        {{ $screening->screening_status }}
                                    </td>
                                    <td class="py-4 px-6 text-slate-600 max-w-md">
                                        {{ $screening->clinical_remarks ?? 'No remarks logged.' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 px-6 text-center text-slate-400">
                                        No M-CHAT-R screening records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @else
            {{-- ===================================================================== --}}
            {{-- PARENT / GUARDIAN VIEW: CHILD RISK FOCUS + GUIDANCE & SCORE SCALE     --}}
            {{-- ===================================================================== --}}
            <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Card 1: Child Current Risk Classification --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 border-l-4 {{ $riskAccentBorder }} p-6 shadow-2xs">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Current Risk Classification</div>
                    <div class="text-2xl font-bold {{ $riskTextColor }} mt-2">{{ $latestRisk }}</div>
                    <div class="text-xs text-slate-500 mt-1">
                        {{ $latestChildScreening?->child?->full_name ?? 'Registered Child Profile' }}
                    </div>
                </div>

                {{-- Card 2: Latest M-CHAT-R Score --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 border-l-4 border-l-[#2C6693] p-6 shadow-2xs">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Latest M-CHAT-R Score</div>
                    <div class="text-2xl font-bold text-slate-900 mt-2">
                        {{ $latestChildScreening ? $latestChildScreening->total_score . ' / 20' : 'Not Screened' }}
                    </div>
                    <div class="text-xs text-slate-500 mt-1">
                        20-item parent developmental checklist
                    </div>
                </div>

                {{-- Card 3: Screening Date & Status --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 border-l-4 border-l-slate-400 p-6 shadow-2xs">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Assessment Status</div>
                    <div class="text-2xl font-bold text-slate-900 mt-2">
                        {{ $latestChildScreening?->screening_status ?? 'Pending' }}
                    </div>
                    <div class="text-xs text-slate-500 mt-1">
                        @if ($latestChildScreening?->screening_datetime)
                            Evaluated on {{ \Carbon\Carbon::parse($latestChildScreening->screening_datetime)->format('d M Y') }}
                        @else
                            Awaiting initial M-CHAT-R submission
                        @endif
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                {{-- Left Column (7 cols): Child's Screening Record & Remarks --}}
                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100">
                        <h2 class="text-base font-bold text-slate-900">Your Child&rsquo;s Screening History</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Official M-CHAT-R evaluations linked to your account</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    <th class="py-3 px-6">Child</th>
                                    <th class="py-3 px-4">Score</th>
                                    <th class="py-3 px-4">Risk Level</th>
                                    <th class="py-3 px-6">Clinical Remarks</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse ($screenings as $screening)
                                    @php
                                        $badgeClass = match ($screening->risk_level) {
                                            'High Risk' => 'bg-[#FDF3F0] text-[#E07A5F]',
                                            'Medium Risk' => 'bg-[#FDF8EF] text-[#D49A42]',
                                            'Low Risk' => 'bg-[#EFF7F2] text-[#5E9C76]',
                                            default => 'bg-slate-100 text-slate-600',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="py-4 px-6">
                                            <div class="font-bold text-slate-900">{{ $screening->child?->full_name }}</div>
                                            <div class="text-[11px] text-slate-400 mt-0.5">
                                                {{ $screening->screening_datetime ? \Carbon\Carbon::parse($screening->screening_datetime)->format('d M Y') : '' }} &bull; {{ $screening->screening_status }}
                                            </div>
                                        </td>
                                        <td class="py-4 px-4 font-bold text-slate-900 whitespace-nowrap">
                                            {{ $screening->total_score }} / 20
                                        </td>
                                        <td class="py-4 px-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $badgeClass }}">
                                                {{ $screening->risk_level }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-slate-600">
                                            {{ $screening->clinical_remarks ?? 'No remarks logged.' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-8 px-6 text-center text-slate-400">
                                            No M-CHAT-R screening has been completed for your child yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Right Column (5 cols): Clinical Guidance & Risk Tier Reference --}}
                <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Understanding M-CHAT-R Results</h2>
                        <p class="text-xs text-slate-400 mt-0.5">MOH &amp; JKM BPPOKU early developmental guidance</p>
                    </div>

                    <div class="space-y-2.5 text-xs">
                        <div class="p-3 rounded-xl bg-[#EFF7F2]/60 border border-[#5E9C76]/25">
                            <div class="font-bold text-[#5E9C76]">Low Risk (Score 0 &ndash; 2)</div>
                            <p class="text-slate-600 mt-0.5">Continue routine developmental monitoring during scheduled well-child clinic visits.</p>
                        </div>

                        <div class="p-3 rounded-xl bg-[#FDF8EF]/70 border border-[#D49A42]/25">
                            <div class="font-bold text-[#D49A42]">Medium Risk (Score 3 &ndash; 7)</div>
                            <p class="text-slate-600 mt-0.5">A structured M-CHAT-R Follow-Up Interview is recommended with an NGO Case Officer or healthcare provider.</p>
                        </div>

                        <div class="p-3 rounded-xl bg-[#FDF3F0]/70 border border-[#E07A5F]/25">
                            <div class="font-bold text-[#E07A5F]">High Risk (Score 8 &ndash; 20)</div>
                            <p class="text-slate-600 mt-0.5">Immediate referral to a Pediatrician or Child Psychiatrist is advised. Download your Official PDF Report for clinical referral.</p>
                        </div>
                    </div>

                    <div class="pt-1">
                        <a href="{{ route('reports.index') }}"
                           class="w-full inline-flex items-center justify-center bg-[#2C6693] hover:bg-[#214E72] text-white text-xs font-semibold py-2.5 px-4 rounded-xl shadow-2xs transition">
                            View Full Analytics &amp; Download Referral PDF
                        </a>
                    </div>
                </div>
            </section>
        @endif

    </div>
</div>
@endsection