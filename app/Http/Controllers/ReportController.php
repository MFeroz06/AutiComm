<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\ChildProgress;
use App\Models\CommunicationLog;
use App\Models\Screening;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    private function resolveCurrentUser(): ?User
    {
        // Temporary test fallback until Module 1 auth middleware is merged
        return Auth::check()
            ? Auth::user()
            : User::where('email', 'parent@auticomm.test')->first();
    }

    private function authorizeChildAccess(Child $child): void
    {
        $currentUser = $this->resolveCurrentUser();
        $isAdmin = $currentUser?->role === 'NGO Administrator';

        if (! $isAdmin && $child->parent_id !== $currentUser?->id) {
            abort(403, 'Unauthorized access to child record.');
        }
    }

    public function index(Request $request)
    {
        $currentUser = $this->resolveCurrentUser();
        $isAdmin = $currentUser?->role === 'NGO Administrator';

        // NGO Officer sees all active children; Parent sees only their own children
        $children = $isAdmin
            ? Child::where('is_active', true)->orderBy('full_name')->get()
            : Child::where('parent_id', $currentUser?->id)->where('is_active', true)->get();

        $selectedChildId = $request->integer('child_id') ?: ($children->first()?->id);
        $selectedChild = $children->firstWhere('id', $selectedChildId) ?? $children->first();

        $range = $request->input('range', '30'); // '7', '30', '90', 'all'
        $startDate = match ($range) {
            '7' => now()->subDays(7)->toDateString(),
            '90' => now()->subDays(90)->toDateString(),
            'all' => '2000-01-01',
            default => now()->subDays(30)->toDateString(),
        };
        $endDate = now()->toDateString();

        $latestScreening = null;
        $latestProgress = null;
        $communicationLogs = collect();
        $progressRecords = collect();
        $screenings = collect();
        $timeline = collect();
        $emotionStats = collect();
        $totalTaps = 0;
        $topCard = null;
        $topEmotion = null;

        if ($selectedChild) {
            $selectedChild->load('parent');

            $screenings = Screening::where('child_id', $selectedChild->id)
                ->when($range !== 'all', fn ($q) => $q->whereDate('screening_datetime', '>=', $startDate))
                ->orderByDesc('screening_datetime')
                ->get();

            $latestScreening = $screenings->first()
                ?? Screening::where('child_id', $selectedChild->id)->orderByDesc('screening_datetime')->first();

            $progressRecords = ChildProgress::where('child_id', $selectedChild->id)
                ->when($range !== 'all', fn ($q) => $q->whereBetween('record_date', [$startDate, $endDate]))
                ->orderByDesc('record_date')
                ->orderByDesc('id')
                ->get();

            $latestProgress = $progressRecords->first()
                ?? ChildProgress::where('child_id', $selectedChild->id)->orderByDesc('record_date')->orderByDesc('id')->first();

            $communicationLogs = CommunicationLog::where('child_id', $selectedChild->id)
                ->when($range !== 'all', fn ($q) => $q->whereBetween('log_date', [$startDate, $endDate]))
                ->orderByDesc('log_date')
                ->orderByDesc('id')
                ->get();

            $totalTaps = (int) $communicationLogs->sum('usage_frequency');

            $topCard = $communicationLogs
                ->groupBy('selected_card')
                ->map(fn ($g) => $g->sum('usage_frequency'))
                ->sortDesc()
                ->keys()
                ->first();

            $topEmotion = $communicationLogs
                ->whereNotNull('emotion_tag')
                ->groupBy('emotion_tag')
                ->map(fn ($g) => $g->sum('usage_frequency'))
                ->sortDesc()
                ->keys()
                ->first();

            $groupedEmotions = $communicationLogs
                ->groupBy(fn ($log) => $log->emotion_tag ?: 'Neutral / Needs')
                ->map(fn ($g) => (int) $g->sum('usage_frequency'))
                ->sortDesc()
                ->take(4);

            $denom = max($totalTaps, 1);
            $palette = [
                'bg-[#2C6693] text-[#2C6693]',
                'bg-[#5E9C76] text-[#5E9C76]',
                'bg-[#D49A42] text-[#D49A42]',
                'bg-[#E07A5F] text-[#E07A5F]',
            ];
            $idx = 0;

            foreach ($groupedEmotions as $label => $taps) {
                $pct = (int) round(($taps / $denom) * 100);
                $widthClass = match (true) {
                    $pct >= 80 => 'w-full',
                    $pct >= 60 => 'w-3/4',
                    $pct >= 40 => 'w-1/2',
                    $pct >= 20 => 'w-1/3',
                    $pct >= 10 => 'w-1/5',
                    default => 'w-1/12',
                };
                $colors = explode(' ', $palette[$idx % count($palette)]);
                $emotionStats->push([
                    'label' => $label,
                    'taps' => $taps,
                    'pct' => $pct,
                    'widthClass' => $widthClass,
                    'barColor' => $colors[0],
                    'textColor' => $colors[1],
                ]);
                $idx++;
            }

            foreach ($screenings as $scr) {
                $dt = Carbon::parse($scr->screening_datetime);
                $tier = strtoupper($scr->risk_level ?? 'PENDING');
                $badgeType = match ($scr->risk_level) {
                    'High Risk' => 'high',
                    'Medium Risk' => 'medium',
                    default => 'low',
                };

                $timeline->push([
                    'sort_date' => $dt->timestamp,
                    'date' => $dt->format('d M Y'),
                    'code' => 'SCR-' . $dt->format('Y') . '-' . str_pad((string) $scr->id, 3, '0', STR_PAD_LEFT),
                    'type' => 'screening',
                    'category' => 'M-CHAT-R Screening',
                    'entity' => 'ScreeningRecord',
                    'metric' => $scr->total_score . ' / 20',
                    'metricSub' => $scr->screening_status,
                    'badge' => $tier,
                    'badgeType' => $badgeType,
                    'highlight' => $scr->risk_level === 'High Risk',
                    'note' => $scr->clinical_remarks ?: 'M-CHAT-R 20-item developmental evaluation',
                ]);
            }

            foreach ($progressRecords as $prg) {
                $dt = Carbon::parse($prg->record_date);
                $timeline->push([
                    'sort_date' => $dt->timestamp,
                    'date' => $dt->format('d M Y'),
                    'code' => 'PRG-' . $dt->format('Y') . '-' . str_pad((string) $prg->id, 3, '0', STR_PAD_LEFT),
                    'type' => 'progress',
                    'progress_id' => $prg->id,
                    'raw_date' => $dt->format('Y-m-d'),
                    'raw_percentage' => (float) $prg->progress_percentage,
                    'raw_trend' => $prg->progress_trend ?? 'Steady',
                    'category' => 'Developmental Milestone',
                    'entity' => 'ChildProgress',
                    'metric' => number_format((float) $prg->progress_percentage, 1) . '%',
                    'metricSub' => $prg->progress_trend ?? 'Recorded',
                    'badge' => 'MILESTONE',
                    'badgeType' => 'info',
                    'highlight' => false,
                    'note' => $prg->milestone_note,
                ]);
            }

            foreach ($communicationLogs as $log) {
                $dt = Carbon::parse($log->log_date);
                $timeline->push([
                    'sort_date' => $dt->timestamp,
                    'date' => $dt->format('d M Y'),
                    'code' => 'AAC-' . $dt->format('Y') . '-' . str_pad((string) $log->id, 3, '0', STR_PAD_LEFT),
                    'type' => 'aac',
                    'category' => "AAC Card: '" . $log->selected_card . "'",
                    'entity' => 'CommunicationLog',
                    'metric' => $log->usage_frequency . ' Taps',
                    'metricSub' => 'Mood: ' . ($log->emotion_tag ?? 'Neutral'),
                    'badge' => 'LOGGED',
                    'badgeType' => 'low',
                    'highlight' => false,
                    'note' => 'Daily visual communication board tap log',
                ]);
            }

            $timeline = $timeline->sortByDesc('sort_date')->values();
        }

        return view('reports.index', compact(
            'currentUser',
            'isAdmin',
            'children',
            'selectedChild',
            'range',
            'startDate',
            'endDate',
            'latestScreening',
            'latestProgress',
            'screenings',
            'progressRecords',
            'communicationLogs',
            'timeline',
            'emotionStats',
            'totalTaps',
            'topCard',
            'topEmotion'
        ));
    }

    public function storeProgress(Request $request)
    {
        $validated = $request->validate([
            'child_id' => ['required', 'exists:children,id'],
            'record_date' => ['required', 'date'],
            'progress_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'progress_trend' => ['required', 'string', 'max:50'],
            'milestone_note' => ['required', 'string', 'max:500'],
        ]);

        $child = Child::findOrFail($validated['child_id']);
        $this->authorizeChildAccess($child);

        ChildProgress::create($validated);

        return redirect()
            ->route('reports.index', [
                'child_id' => $child->id,
                'range' => $request->input('range', '30'),
            ])
            ->with('success', 'Developmental milestone added successfully.');
    }

    public function updateProgress(Request $request, ChildProgress $progress)
    {
        $child = Child::findOrFail($progress->child_id);
        $this->authorizeChildAccess($child);

        $validated = $request->validate([
            'record_date' => ['required', 'date'],
            'progress_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'progress_trend' => ['required', 'string', 'max:50'],
            'milestone_note' => ['required', 'string', 'max:500'],
        ]);

        $progress->update($validated);

        return redirect()
            ->route('reports.index', [
                'child_id' => $progress->child_id,
                'range' => $request->input('range', '30'),
            ])
            ->with('success', 'Developmental milestone updated successfully.');
    }

    public function destroyProgress(Request $request, ChildProgress $progress)
    {
        $child = Child::findOrFail($progress->child_id);
        $this->authorizeChildAccess($child);

        $childId = $progress->child_id;
        $progress->delete();

        return redirect()
            ->route('reports.index', [
                'child_id' => $childId,
                'range' => $request->input('range', '30'),
            ])
            ->with('success', 'Developmental milestone deleted.');
    }

    public function screenings()
    {
        $currentUser = $this->resolveCurrentUser();
        $isAdmin = $currentUser?->role === 'NGO Administrator';

        // NGO Officer sees all screenings; Parent sees only their own children's screenings
        $baseQuery = Screening::with(['child', 'parent'])
            ->when(! $isAdmin, function ($query) use ($currentUser) {
                $query->whereHas('child', fn ($q) => $q->where('parent_id', $currentUser?->id));
            });

        $screenings = (clone $baseQuery)
            ->orderByDesc('screening_datetime')
            ->get();

        $riskCounts = [
            'Low Risk' => (clone $baseQuery)->where('risk_level', 'Low Risk')->count(),
            'Medium Risk' => (clone $baseQuery)->where('risk_level', 'Medium Risk')->count(),
            'High Risk' => (clone $baseQuery)->where('risk_level', 'High Risk')->count(),
        ];

        return view('reports.screenings', compact('screenings', 'riskCounts', 'isAdmin'));
    }

    public function exportPdf(Request $request, Child $child)
    {
        $this->authorizeChildAccess($child);

        $startDate = $request->input('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $child->load(['parent.user', 'screenings']);

        $latestScreening = Screening::where('child_id', $child->id)
            ->orderByDesc('screening_datetime')
            ->first();

        $communicationLogs = CommunicationLog::where('child_id', $child->id)
            ->whereBetween('log_date', [$startDate, $endDate])
            ->orderByDesc('log_date')
            ->get();

        $progressRecords = ChildProgress::where('child_id', $child->id)
            ->whereBetween('record_date', [$startDate, $endDate])
            ->orderByDesc('record_date')
            ->get();

        $latestProgress = $progressRecords->first()
            ?? ChildProgress::where('child_id', $child->id)->orderByDesc('record_date')->first();

        $topCards = $communicationLogs
            ->groupBy('selected_card')
            ->map(fn ($g) => (int) $g->sum('usage_frequency'))
            ->sortDesc()
            ->take(5);

        $totalTaps = (int) $communicationLogs->sum('usage_frequency');

        $pdf = Pdf::loadView('reports.pdf', compact(
            'child',
            'latestScreening',
            'latestProgress',
            'startDate',
            'endDate',
            'communicationLogs',
            'progressRecords',
            'topCards',
            'totalTaps'
        ))->setPaper('a4', 'portrait');

        $safeName = preg_replace('/[^A-Za-z0-9]/', '', $child->full_name);

        return $pdf->download('AutiComm_Report_C' . str_pad((string) $child->id, 3, '0', STR_PAD_LEFT) . '_' . $safeName . '.pdf');
    }
}