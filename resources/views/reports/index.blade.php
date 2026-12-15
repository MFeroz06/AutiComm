@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F4F7FA] text-slate-800 pb-12">
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-6">

        {{-- ==================== TOP ACTION BAR ==================== --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">
                    Child Screening &amp; Developmental Analytics Report
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $isAdmin ? 'Viewing all registered children across NGO branch' : 'Viewing your registered child profiles' }}
                    &bull; Consolidated from Child, Screening, ChildProgress &amp; CommunicationLog
                </p>
            </div>

            {{-- Filter & Overview Controls --}}
            <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-center gap-2.5">
                {{-- Child Selector Dropdown --}}
                <select name="child_id" onchange="this.form.submit()" aria-label="Select Child Profile"
                        class="bg-white border border-slate-200/90 hover:border-slate-300 text-slate-700 text-xs font-medium rounded-lg px-3.5 py-2.5 shadow-2xs focus:outline-none focus:ring-2 focus:ring-[#2C6693]/20 focus:border-[#2C6693] cursor-pointer">
                    @forelse ($children as $childOption)
                        <option value="{{ $childOption->id }}" @selected($selectedChild && $selectedChild->id === $childOption->id)>
                            Child: {{ $childOption->full_name }} ({{ $childOption->ageInMonths() }} mos) — C{{ str_pad((string) $childOption->id, 3, '0', STR_PAD_LEFT) }}
                        </option>
                    @empty
                        <option value="">No active child profiles</option>
                    @endforelse
                </select>

                {{-- Date Range Selector --}}
                <select name="range" onchange="this.form.submit()" aria-label="Select Date Range"
                        class="bg-white border border-slate-200/90 hover:border-slate-300 text-slate-700 text-xs font-medium rounded-lg px-3.5 py-2.5 shadow-2xs focus:outline-none focus:ring-2 focus:ring-[#2C6693]/20 focus:border-[#2C6693] cursor-pointer">
                    <option value="7" @selected($range === '7')>Last 7 Days</option>
                    <option value="30" @selected($range === '30')>Last 30 Days</option>
                    <option value="90" @selected($range === '90')>Last 90 Days</option>
                    <option value="all" @selected($range === 'all')>All Records</option>
                </select>

                {{-- NGO Screening Summary Link --}}
                <a href="{{ route('reports.screenings') }}"
                   class="bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-xs font-medium rounded-lg px-3.5 py-2.5 shadow-2xs transition">
                    Screening Overview
                </a>
            </form>
        </div>

        {{-- ==================== FLASH & VALIDATION MESSAGES ==================== --}}
        @if (session('success'))
            <div class="rounded-xl border border-[#5E9C76]/30 bg-[#EFF7F2] px-4 py-3 text-xs font-medium text-[#2E6B47] flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-[#2E6B47]/70 hover:text-[#2E6B47] font-bold">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-[#E07A5F]/35 bg-[#FDF3F0] px-4 py-3 text-xs text-[#B84A30]">
                <div class="font-bold mb-1">Please fix the following errors:</div>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($selectedChild)
            @php
                $hasRecords = $timeline->isNotEmpty();
                $childCode = 'C' . str_pad((string) $selectedChild->id, 3, '0', STR_PAD_LEFT);
                $latestProgressPct = $latestProgress ? number_format((float) $latestProgress->progress_percentage, 1) . '%' : '0.0%';
                $latestProgressTrend = $latestProgress?->progress_trend ?? 'No trend yet';
                $riskLevel = $latestScreening?->risk_level ?? $selectedChild->screening_status ?? 'Not Screened';
                $riskBadgeClass = match ($riskLevel) {
                    'High Risk' => 'bg-[#FDF3F0] text-[#E07A5F]',
                    'Medium Risk' => 'bg-[#FDF8EF] text-[#D49A42]',
                    'Low Risk' => 'bg-[#EFF7F2] text-[#5E9C76]',
                    default => 'bg-slate-100 text-slate-600',
                };
                $riskValueColor = match ($riskLevel) {
                    'High Risk' => 'text-[#E07A5F]',
                    'Medium Risk' => 'text-[#D49A42]',
                    'Low Risk' => 'text-[#5E9C76]',
                    default => 'text-slate-700',
                };
            @endphp

            {{-- ==================== ROW 1: 4 ENTITY KPI SUMMARY CARDS ==================== --}}
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                {{-- Card 1: ChildProfile Entity --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Child Profile &amp; BPPOKU</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $selectedChild->bppoku_status === 'Registered' ? 'bg-[#EFF7F2] text-[#5E9C76]' : 'bg-[#FDF8EF] text-[#D49A42]' }}">
                            {{ $selectedChild->bppoku_status === 'Registered' ? 'JKM Verified' : 'Pending Review' }}
                        </span>
                    </div>
                    <div class="my-2.5 flex items-baseline gap-2">
                        <span class="text-2xl font-bold text-slate-900">{{ $selectedChild->bppoku_status ?? 'Pending' }}</span>
                        <span class="text-xs font-medium text-slate-400">Bahagian A</span>
                    </div>
                    <div class="text-xs text-slate-500">
                        MyKid: {{ $selectedChild->mykid_number }} &bull; {{ $selectedChild->gender }} &bull; {{ $selectedChild->ageInMonths() }} mos
                    </div>
                </div>

                {{-- Card 2: ScreeningRecord Entity --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Latest M-CHAT-R Score</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold uppercase {{ $riskBadgeClass }}">
                            {{ $riskLevel }}
                        </span>
                    </div>
                    <div class="my-2.5 flex items-baseline justify-between">
                        <span class="text-2xl font-bold {{ $riskValueColor }}">
                            {{ $latestScreening ? $latestScreening->total_score . ' / 20' : 'N/A' }}
                        </span>
                        <span class="text-xs font-medium text-slate-400">20-item scale</span>
                    </div>
                    <div class="text-xs text-slate-500">
                        @if ($latestScreening)
                            Evaluated {{ \Carbon\Carbon::parse($latestScreening->screening_datetime)->format('d M Y') }} &bull; {{ $latestScreening->screening_status }}
                        @else
                            No M-CHAT-R screening submitted yet
                        @endif
                    </div>
                </div>

                {{-- Card 3: ChildProgress Entity --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Developmental Progress</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#EAF2F8] text-[#2C6693]">
                            {{ $latestProgressTrend }}
                        </span>
                    </div>
                    <div class="my-2.5 flex items-baseline justify-between">
                        <span class="text-2xl font-bold text-[#2C6693]">{{ $latestProgressPct }}</span>
                        <span class="text-xs font-medium text-slate-400">Milestone index</span>
                    </div>
                    <div class="text-xs text-slate-500 truncate">
                        {{ $latestProgress?->milestone_note ?? 'Awaiting first milestone assessment' }}
                    </div>
                </div>

                {{-- Card 4: CommunicationLog Entity --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">AAC Communication Logs</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $totalTaps > 0 ? 'bg-[#EFF7F2] text-[#5E9C76]' : 'bg-slate-100 text-slate-500' }}">
                            {{ $totalTaps > 0 ? 'Active Usage' : 'No Taps' }}
                        </span>
                    </div>
                    <div class="my-2.5 flex items-baseline justify-between">
                        <span class="text-2xl font-bold text-slate-900">{{ $totalTaps }} Taps</span>
                        <span class="text-xs font-medium text-slate-400">{{ $range === 'all' ? 'All time' : 'Last ' . $range . ' days' }}</span>
                    </div>
                    <div class="text-xs text-slate-500 truncate">
                        @if ($topCard)
                            Top card: '{{ $topCard }}' &bull; Mood: '{{ $topEmotion ?? 'Neutral' }}'
                        @else
                            No AAC board taps recorded in period
                        @endif
                    </div>
                </div>
            </section>

            {{-- ==================== ROW 2: ASYMMETRIC TWO-COLUMN GRID (8 / 4) ==================== --}}
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                {{-- LEFT PANEL (8 cols): Consolidated Screening, Milestone & AAC Records Table --}}
                <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Child Screening, Milestone &amp; AAC History</h2>
                            <p class="text-xs text-slate-400 mt-0.5">
                                Unified timeline generated by <code class="text-[#2C6693] font-medium">ReportController@index</code>
                            </p>
                        </div>

                        {{-- Filter Tabs + Add Milestone Button --}}
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button" onclick="openCreateMilestoneModal()"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#5E9C76] hover:bg-[#4B8260] text-white shadow-2xs transition">
                                + Add Milestone
                            </button>
                            <button type="button" onclick="filterTimeline('all')" data-filter="all"
                                    class="filter-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#2C6693] text-white transition">
                                All ({{ $timeline->count() }})
                            </button>
                            <button type="button" onclick="filterTimeline('screening')" data-filter="screening"
                                    class="filter-tab px-3 py-1.5 rounded-lg text-xs font-medium bg-[#FDF3F0]/80 text-[#E07A5F] hover:bg-[#FDF3F0] border border-[#E07A5F]/20 transition">
                                M-CHAT-R ({{ $screenings->count() }})
                            </button>
                            <button type="button" onclick="filterTimeline('progress')" data-filter="progress"
                                    class="filter-tab px-3 py-1.5 rounded-lg text-xs font-medium bg-[#FDF8EF]/80 text-[#D49A42] hover:bg-[#FDF8EF] border border-[#D49A42]/20 transition">
                                Milestones ({{ $progressRecords->count() }})
                            </button>
                            <button type="button" onclick="filterTimeline('aac')" data-filter="aac"
                                    class="filter-tab px-3 py-1.5 rounded-lg text-xs font-medium bg-[#EFF7F2]/80 text-[#5E9C76] hover:bg-[#EFF7F2] border border-[#5E9C76]/20 transition">
                                AAC Logs ({{ $communicationLogs->count() }})
                            </button>
                        </div>
                    </div>

                    @if ($hasRecords)
                        {{-- Desktop Table Header --}}
                        <div class="hidden md:grid md:grid-cols-12 gap-3 px-4 py-2.5 bg-slate-50 rounded-xl text-[11px] font-semibold uppercase tracking-wider text-slate-400 border border-slate-100">
                            <div class="col-span-3">Date &amp; Record ID</div>
                            <div class="col-span-3">Module / Entity</div>
                            <div class="col-span-2">Score / Metric</div>
                            <div class="col-span-2">Status / Risk</div>
                            <div class="col-span-2 text-right">Details</div>
                        </div>

                        {{-- Timeline Rows --}}
                        <div id="timelineContainer" class="mt-3 space-y-2.5">
                            @foreach ($timeline as $item)
                                @php
                                    $pillStyle = match ($item['badgeType']) {
                                        'high' => 'bg-[#FDF3F0] text-[#E07A5F]',
                                        'medium' => 'bg-[#FDF8EF] text-[#D49A42]',
                                        'info' => 'bg-[#EAF2F8] text-[#2C6693]',
                                        default => 'bg-[#EFF7F2] text-[#5E9C76]',
                                    };
                                    $rowHighlight = $item['highlight']
                                        ? 'border-[#E07A5F]/35 bg-[#FDF3F0]/25'
                                        : 'border-slate-200/80 bg-white hover:bg-slate-50/70';
                                @endphp
                                <div data-type="{{ $item['type'] }}"
                                     class="timeline-row grid grid-cols-1 md:grid-cols-12 gap-2 md:gap-3 items-center px-4 py-3.5 rounded-xl border {{ $rowHighlight }} transition">
                                    <div class="md:col-span-3">
                                        <div class="text-xs font-bold text-slate-800">{{ $item['date'] }}</div>
                                        <div class="text-[11px] font-mono text-slate-400">{{ $item['code'] }}</div>
                                    </div>
                                    <div class="md:col-span-3">
                                        <div class="text-xs font-semibold text-slate-800">{{ $item['category'] }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $item['entity'] }}</div>
                                    </div>
                                    <div class="md:col-span-2">
                                        <div class="text-xs font-bold text-slate-900">{{ $item['metric'] }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $item['metricSub'] }}</div>
                                    </div>
                                    <div class="md:col-span-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide {{ $pillStyle }}">
                                            {{ $item['badge'] }}
                                        </span>
                                    </div>
                                    <div class="md:col-span-2 md:text-right space-y-1.5">
                                        <span class="block text-[11px] text-slate-500 line-clamp-2" title="{{ $item['note'] }}">
                                            {{ $item['note'] }}
                                        </span>

                                        @if ($item['type'] === 'progress')
                                            <div class="flex items-center md:justify-end gap-1.5 pt-0.5">
                                                <button type="button"
                                                        onclick="openEditMilestoneModal(this)"
                                                        data-action="{{ route('reports.progress.update', $item['progress_id']) }}"
                                                        data-date="{{ $item['raw_date'] }}"
                                                        data-percentage="{{ $item['raw_percentage'] }}"
                                                        data-trend="{{ $item['raw_trend'] }}"
                                                        data-note="{{ $item['note'] }}"
                                                        class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-[#EAF2F8] text-[#2C6693] hover:bg-[#D6E6F2] transition">
                                                    Edit
                                                </button>
                                                <form method="POST"
                                                      action="{{ route('reports.progress.destroy', $item['progress_id']) }}"
                                                      onsubmit="return confirm('Delete this developmental milestone?');"
                                                      class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="range" value="{{ $range }}">
                                                    <button type="submit"
                                                            class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-[#FDF3F0] text-[#E07A5F] hover:bg-[#FADFD7] transition">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Footer with Pagination Controls --}}
                        <div class="mt-5 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-slate-500">
                            <span id="visibleCountLabel">Showing 1&ndash;{{ min(8, $timeline->count()) }} of {{ $timeline->count() }} records</span>

                            <div id="paginationControls" class="flex items-center gap-1.5">
                                <button type="button" id="prevPageBtn" onclick="changePage(-1)"
                                        class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed text-xs font-medium text-slate-700 transition">
                                    &larr; Previous
                                </button>
                                <span id="pageIndicator" class="px-2.5 py-1 text-xs font-semibold text-slate-700">
                                    Page 1 of {{ max(1, (int) ceil($timeline->count() / 8)) }}
                                </span>
                                <button type="button" id="nextPageBtn" onclick="changePage(1)"
                                        class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed text-xs font-medium text-slate-700 transition">
                                    Next &rarr;
                                </button>
                            </div>
                        </div>
                    @else
                        {{-- Empty State Container --}}
                        <div class="my-6 py-12 px-6 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 text-center">
                            <h3 class="text-sm font-bold text-slate-800">No screening or progress records available for this child</h3>
                            <p class="text-xs text-slate-500 max-w-md mx-auto mt-1">
                                This child profile (<span class="font-semibold text-slate-700">{{ $selectedChild->full_name }}</span>) has not yet completed an M-CHAT-R screening or AAC session in the selected range.
                            </p>
                            <div class="mt-4 inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[#FDF8EF] text-[#D49A42] text-xs font-medium">
                                <span>PDF Export disabled until at least one record is logged</span>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- RIGHT COLUMN (4 cols): Stacked Analytics & Export Cards --}}
                <div class="lg:col-span-4 space-y-5">

                    {{-- NGO-ONLY CARD: Branch-Wide M-CHAT-R Risk Distribution Pie Chart (All Children) --}}
                    @if ($isAdmin)
                        @php
                            $totalChildrenCount = $children->count();
                            $riskSegments = [
                                [
                                    'label' => 'High Risk',
                                    'count' => $children->filter(fn ($c) => ($c->latestScreening?->risk_level ?? $c->screening_status) === 'High Risk')->count(),
                                    'color' => '#E07A5F',
                                ],
                                [
                                    'label' => 'Medium Risk',
                                    'count' => $children->filter(fn ($c) => ($c->latestScreening?->risk_level ?? $c->screening_status) === 'Medium Risk')->count(),
                                    'color' => '#D49A42',
                                ],
                                [
                                    'label' => 'Low Risk',
                                    'count' => $children->filter(fn ($c) => ($c->latestScreening?->risk_level ?? $c->screening_status) === 'Low Risk')->count(),
                                    'color' => '#5E9C76',
                                ],
                                [
                                    'label' => 'Not Screened',
                                    'count' => $children->filter(fn ($c) => ! in_array(($c->latestScreening?->risk_level ?? $c->screening_status), ['High Risk', 'Medium Risk', 'Low Risk'], true))->count(),
                                    'color' => '#94A3B8',
                                ],
                            ];
                            $radius = 36;
                            $circumference = 2 * pi() * $radius;
                            $strokeOffset = 0;
                        @endphp
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="text-base font-bold text-slate-900">Branch Risk Distribution</h2>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#EAF2F8] text-[#2C6693]">
                                    NGO View Only
                                </span>
                            </div>
                            <p class="text-xs text-slate-400 mt-0.5">
                                All registered children ({{ $totalChildrenCount }} total) &bull; M-CHAT-R tiers
                            </p>

                            @if ($totalChildrenCount > 0)
                                <div class="mt-5 flex items-center gap-5">
                                    {{-- SVG Donut / Pie Chart (Explicit 96x96 sizing) --}}
                                    <div class="relative shrink-0" style="width: 96px; height: 96px;">
                                        <svg viewBox="0 0 100 100" width="96" height="96" style="width: 96px; height: 96px; transform: rotate(-90deg);">
                                            <circle cx="50" cy="50" r="{{ $radius }}" fill="transparent" stroke="#F1F5F9" stroke-width="14" />
                                            @foreach ($riskSegments as $seg)
                                                @if ($seg['count'] > 0)
                                                    @php
                                                        $segmentLength = ($seg['count'] / $totalChildrenCount) * $circumference;
                                                    @endphp
                                                    <circle cx="50" cy="50" r="{{ $radius }}"
                                                            fill="transparent"
                                                            stroke="{{ $seg['color'] }}"
                                                            stroke-width="14"
                                                            stroke-dasharray="{{ $segmentLength }} {{ $circumference }}"
                                                            stroke-dashoffset="-{{ $strokeOffset }}" />
                                                    @php $strokeOffset += $segmentLength; @endphp
                                                @endif
                                            @endforeach
                                        </svg>
                                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                            <span class="text-base font-bold text-slate-900 leading-none">{{ $totalChildrenCount }}</span>
                                            <span class="text-[9px] font-medium text-slate-400 mt-0.5">Children</span>
                                        </div>
                                    </div>

                                    {{-- Risk Tier Legend --}}
                                    <div class="flex-1 space-y-2">
                                        @foreach ($riskSegments as $seg)
                                            @php
                                                $pct = round(($seg['count'] / $totalChildrenCount) * 100);
                                            @endphp
                                            <div class="flex items-center justify-between text-xs">
                                                <div class="flex items-center gap-2">
                                                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $seg['color'] }};"></span>
                                                    <span class="font-medium text-slate-700">{{ $seg['label'] }}</span>
                                                </div>
                                                <span class="font-bold text-slate-800">{{ $pct }}% ({{ $seg['count'] }})</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <p class="text-xs text-slate-400 py-5 text-center">No registered children in branch yet.</p>
                            @endif
                        </div>
                    @endif

                    {{-- Right Card 1: AAC Emotion & Card Distribution --}}
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs">
                        <h2 class="text-base font-bold text-slate-900">AAC Emotion &amp; Card Distribution</h2>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Aggregated from <code class="text-slate-600 font-medium">CommunicationLog</code>
                        </p>

                        <div class="mt-5 space-y-4">
                            @forelse ($emotionStats as $stat)
                                <div>
                                    <div class="flex items-center justify-between text-xs mb-1.5">
                                        <span class="font-semibold text-slate-700">{{ $stat['label'] }}</span>
                                        <span class="font-bold {{ $stat['textColor'] }}">{{ $stat['pct'] }}% ({{ $stat['taps'] }} taps)</span>
                                    </div>
                                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full {{ $stat['barColor'] }} {{ $stat['widthClass'] }} rounded-full transition-all duration-500"></div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-slate-400 py-4 text-center">No AAC emotion logs recorded in this period.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Right Card 2: Official Summary & PDF Export Package --}}
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#EFF7F2] text-[#5E9C76]">
                            Official JKM / MOH Compliant
                        </span>
                        <h2 class="text-base font-bold text-slate-900 mt-2.5">Child Analytics &amp; Referral PDF</h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Standardized clinical export package via <code class="text-slate-700 font-medium">DomPDF</code>
                        </p>

                        <div class="mt-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200/70 space-y-1.5">
                            <div class="text-xs font-semibold text-slate-700">
                                Included Data for {{ $selectedChild->full_name }} ({{ $childCode }}):
                            </div>
                            <ul class="text-[11px] text-slate-500 space-y-1.5 pl-1">
                                <li class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#2C6693]"></span>
                                    <span>BPPOKU Bahagian A Child Biodata (<code class="text-slate-600">Child</code>)</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#2C6693]"></span>
                                    <span>M-CHAT-R Score: {{ $latestScreening ? $latestScreening->total_score . '/20 — ' . $latestScreening->risk_level : 'Not Screened' }}</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#2C6693]"></span>
                                    <span>Milestone Trend: {{ $latestProgressPct }} Achieved</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#2C6693]"></span>
                                    <span>AAC Summary: {{ $totalTaps }} Taps Recorded</span>
                                </li>
                            </ul>
                        </div>

                        <button type="button"
                                onclick="openPdfModal()"
                                @disabled(! $hasRecords)
                                class="mt-4 w-full bg-[#2C6693] hover:bg-[#214E72] disabled:bg-slate-300 disabled:cursor-not-allowed text-white text-xs font-semibold py-3 px-4 rounded-xl shadow-xs flex items-center justify-center gap-2 transition">
                            <span>Generate Official PDF Report</span>
                        </button>
                    </div>

                </div>
            </section>

            {{-- ==================== PDF EXPORT PREVIEW MODAL ==================== --}}
            <div id="pdfModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs items-center justify-center p-4">
                <div class="bg-white rounded-2xl max-w-2xl w-full shadow-xl border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">PDFExportView — Official Report Preview</h3>
                            <p class="text-[11px] text-slate-500">AutiComm_Report_{{ $childCode }}_{{ preg_replace('/[^A-Za-z0-9]/', '', $selectedChild->full_name) }}.pdf</p>
                        </div>
                        <button type="button" onclick="closePdfModal()" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-500 hover:bg-slate-200/70">
                            &times;
                        </button>
                    </div>

                    <div class="p-6 sm:p-8 space-y-5 max-h-[70vh] overflow-y-auto text-xs text-slate-700">
                        <div class="flex items-start justify-between border-b border-slate-200 pb-4">
                            <div>
                                <div class="text-base font-bold text-[#2C6693]">AutiComm Early Screening &amp; Analytics Report</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Period: {{ $startDate }} to {{ $endDate }}</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $riskBadgeClass }}">
                                {{ $riskLevel }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200/70">
                            <div>
                                <div class="text-[10px] uppercase font-semibold text-slate-400">Child Name</div>
                                <div class="font-bold text-slate-900">{{ $selectedChild->full_name }} ({{ $childCode }})</div>
                            </div>
                            <div>
                                <div class="text-[10px] uppercase font-semibold text-slate-400">MyKid / BPPOKU</div>
                                <div class="font-semibold text-slate-800">{{ $selectedChild->mykid_number }} &bull; {{ $selectedChild->bppoku_status ?? 'Pending' }}</div>
                            </div>
                            <div>
                                <div class="text-[10px] uppercase font-semibold text-slate-400">Latest M-CHAT-R</div>
                                <div class="font-bold {{ $riskValueColor }}">{{ $latestScreening ? $latestScreening->total_score . ' / 20' : 'N/A' }}</div>
                            </div>
                            <div>
                                <div class="text-[10px] uppercase font-semibold text-slate-400">Milestone Progress</div>
                                <div class="font-bold text-[#2C6693]">{{ $latestProgressPct }} ({{ $latestProgressTrend }})</div>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2">
                        <button type="button" onclick="closePdfModal()"
                                class="px-4 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-xs font-semibold text-slate-600 transition">
                            Cancel
                        </button>
                        <a href="{{ route('reports.pdf', ['child' => $selectedChild->id, 'start_date' => $startDate, 'end_date' => $endDate]) }}"
                           class="px-4 py-2 rounded-lg bg-[#2C6693] hover:bg-[#214E72] text-white text-xs font-semibold transition">
                            Download Official PDF
                        </a>
                    </div>
                </div>
            </div>

            {{-- ==================== ADD / EDIT MILESTONE MODAL ==================== --}}
            <div id="milestoneModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs items-center justify-center p-4">
                <div class="bg-white rounded-2xl max-w-lg w-full shadow-xl border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                        <div>
                            <h3 id="milestoneModalTitle" class="text-sm font-bold text-slate-900">Add Developmental Milestone</h3>
                            <p class="text-[11px] text-slate-500">{{ $selectedChild->full_name }} ({{ $childCode }})</p>
                        </div>
                        <button type="button" onclick="closeMilestoneModal()" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-500 hover:bg-slate-200/70">
                            &times;
                        </button>
                    </div>

                    <form id="milestoneForm" method="POST" action="{{ route('reports.progress.store') }}" class="p-6 space-y-4 text-xs">
                        @csrf
                        <input type="hidden" id="milestoneMethod" name="_method" value="POST" disabled>
                        <input type="hidden" name="child_id" value="{{ $selectedChild->id }}">
                        <input type="hidden" name="range" value="{{ $range }}">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="milestoneDate" class="block font-semibold text-slate-700 mb-1">Record Date</label>
                                <input type="date" id="milestoneDate" name="record_date" required
                                       value="{{ now()->toDateString() }}"
                                       class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#2C6693]/20 focus:border-[#2C6693]">
                            </div>

                            <div>
                                <label for="milestonePercentage" class="block font-semibold text-slate-700 mb-1">Progress (%)</label>
                                <input type="number" id="milestonePercentage" name="progress_percentage" required
                                       min="0" max="100" step="0.1" placeholder="e.g. 72.5"
                                       class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#2C6693]/20 focus:border-[#2C6693]">
                            </div>
                        </div>

                        <div>
                            <label for="milestoneTrend" class="block font-semibold text-slate-700 mb-1">Progress Trend</label>
                            <select id="milestoneTrend" name="progress_trend" required
                                    class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-[#2C6693]/20 focus:border-[#2C6693]">
                                <option value="Improving">Improving</option>
                                <option value="Steady">Steady</option>
                                <option value="Needs Attention">Needs Attention</option>
                                <option value="Breakthrough">Breakthrough</option>
                            </select>
                        </div>

                        <div>
                            <label for="milestoneNote" class="block font-semibold text-slate-700 mb-1">Milestone Note</label>
                            <textarea id="milestoneNote" name="milestone_note" rows="3" required maxlength="500"
                                      placeholder="Describe observed developmental progress or speech/motor milestone..."
                                      class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#2C6693]/20 focus:border-[#2C6693]"></textarea>
                        </div>

                        <div class="pt-2 flex items-center justify-end gap-2">
                            <button type="button" onclick="closeMilestoneModal()"
                                    class="px-4 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold transition">
                                Cancel
                            </button>
                            <button type="submit" id="milestoneSubmitBtn"
                                    class="px-4 py-2 rounded-lg bg-[#2C6693] hover:bg-[#214E72] text-white font-semibold transition">
                                Save Milestone
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-200/80 p-10 text-center">
                <h2 class="text-base font-bold text-slate-800">No Active Child Profiles Found</h2>
                <p class="text-xs text-slate-500 mt-1">Register a child profile first to view screening and developmental analytics.</p>
            </div>
        @endif
    </div>
</div>

<script>
    const PAGE_SIZE = 8;
    let currentFilter = 'all';
    let currentPage = 1;

    function getFilteredRows() {
        const allRows = Array.from(document.querySelectorAll('.timeline-row'));
        return currentFilter === 'all'
            ? allRows
            : allRows.filter(row => row.dataset.type === currentFilter);
    }

    function renderTimelinePage() {
        const allRows = Array.from(document.querySelectorAll('.timeline-row'));
        if (!allRows.length) return;

        const filtered = getFilteredRows();
        const totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
        currentPage = Math.min(Math.max(1, currentPage), totalPages);

        const startIdx = (currentPage - 1) * PAGE_SIZE;
        const endIdx = startIdx + PAGE_SIZE;

        allRows.forEach(row => row.classList.add('hidden'));
        filtered.slice(startIdx, endIdx).forEach(row => row.classList.remove('hidden'));

        const label = document.getElementById('visibleCountLabel');
        if (label) {
            if (filtered.length === 0) {
                label.textContent = 'Showing 0 records';
            } else {
                label.textContent = `Showing ${startIdx + 1}–${Math.min(endIdx, filtered.length)} of ${filtered.length} records`;
            }
        }

        const pageIndicator = document.getElementById('pageIndicator');
        if (pageIndicator) {
            pageIndicator.textContent = `Page ${currentPage} of ${totalPages}`;
        }

        const prevBtn = document.getElementById('prevPageBtn');
        const nextBtn = document.getElementById('nextPageBtn');
        if (prevBtn) prevBtn.disabled = currentPage <= 1;
        if (nextBtn) nextBtn.disabled = currentPage >= totalPages;
    }

    function filterTimeline(type) {
        currentFilter = type;
        currentPage = 1;

        document.querySelectorAll('.filter-tab').forEach(tab => {
            const isActive = tab.dataset.filter === type;
            tab.classList.toggle('ring-2', isActive);
            tab.classList.toggle('ring-offset-1', isActive);
            tab.classList.toggle('ring-[#2C6693]/40', isActive);
        });

        renderTimelinePage();
    }

    function changePage(delta) {
        currentPage += delta;
        renderTimelinePage();
    }

    function openPdfModal() {
        const modal = document.getElementById('pdfModal');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePdfModal() {
        const modal = document.getElementById('pdfModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openCreateMilestoneModal() {
        const modal = document.getElementById('milestoneModal');
        const form = document.getElementById('milestoneForm');
        const methodInput = document.getElementById('milestoneMethod');
        if (!modal || !form) return;

        document.getElementById('milestoneModalTitle').textContent = 'Add Developmental Milestone';
        document.getElementById('milestoneSubmitBtn').textContent = 'Save Milestone';

        form.action = @json(route('reports.progress.store'));
        methodInput.disabled = true;

        document.getElementById('milestoneDate').value = @json(now()->toDateString());
        document.getElementById('milestonePercentage').value = '';
        document.getElementById('milestoneTrend').value = 'Improving';
        document.getElementById('milestoneNote').value = '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openEditMilestoneModal(btn) {
        const modal = document.getElementById('milestoneModal');
        const form = document.getElementById('milestoneForm');
        const methodInput = document.getElementById('milestoneMethod');
        if (!modal || !form) return;

        document.getElementById('milestoneModalTitle').textContent = 'Edit Developmental Milestone';
        document.getElementById('milestoneSubmitBtn').textContent = 'Update Milestone';

        form.action = btn.dataset.action;
        methodInput.value = 'PUT';
        methodInput.disabled = false;

        document.getElementById('milestoneDate').value = btn.dataset.date;
        document.getElementById('milestonePercentage').value = btn.dataset.percentage;
        document.getElementById('milestoneTrend').value = btn.dataset.trend;
        document.getElementById('milestoneNote').value = btn.dataset.note;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeMilestoneModal() {
        const modal = document.getElementById('milestoneModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('DOMContentLoaded', renderTimelinePage);
</script>
@endsection