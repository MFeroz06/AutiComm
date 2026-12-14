<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>AutiComm Official Clinical Screening &amp; Developmental Report</title>
    <style>
        @page {
            margin: 15mm 15mm 18mm 15mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
            color: #000000;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }

        /* Top Classification Header */
        .confidential-bar {
            border: 1.5px solid #000000;
            color: #000000;
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 4px 8px;
            text-align: center;
            margin-bottom: 10px;
        }

        /* Official Letterhead */
        .letterhead {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #000000;
            margin-bottom: 12px;
        }
        .letterhead td {
            border: none;
            padding: 0 0 8px 0;
            vertical-align: top;
        }
        .org-title {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin: 0;
            color: #000000;
        }
        .org-sub {
            font-size: 9px;
            color: #222222;
            margin: 2px 0 0 0;
        }
        .org-ref {
            font-size: 8px;
            color: #444444;
            margin: 3px 0 0 0;
        }
        .doc-meta {
            text-align: right;
            font-size: 8.5px;
            color: #000000;
        }
        .doc-type-box {
            display: inline-block;
            border: 1px solid #000000;
            padding: 2px 6px;
            font-weight: bold;
            font-size: 8px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        /* Section Headings */
        .section-title {
            background-color: #EFEFEF;
            border: 1px solid #000000;
            border-left: 4px solid #000000;
            color: #000000;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 4px 8px;
            margin-top: 12px;
            margin-bottom: 0;
        }

        /* Data Tables */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #000000;
            padding: 5px 7px;
            text-align: left;
            vertical-align: top;
            font-size: 9px;
            color: #000000;
        }
        table.data-table th {
            background-color: #F7F7F7;
            font-weight: bold;
            font-size: 8.5px;
            text-transform: uppercase;
        }

        /* Plain Bold Status Text (No Square Box) */
        .status-text {
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Grayscale Progress Bar */
        .bar-track {
            width: 100%;
            height: 6px;
            border: 1px solid #000000;
            background-color: #FFFFFF;
            margin-top: 3px;
        }
        .bar-fill {
            height: 6px;
            background-color: #333333;
        }

        /* Remarks Box */
        .remarks-box {
            border: 1px solid #000000;
            border-top: none;
            background-color: #FAFAFA;
            padding: 6px 8px;
            font-size: 9px;
            margin-bottom: 8px;
        }

        /* Disclaimer Box */
        .disclaimer {
            margin-top: 14px;
            padding: 7px 9px;
            border: 1px solid #000000;
            background-color: #F7F7F7;
            font-size: 8px;
            color: #111111;
            line-height: 1.4;
        }

        /* Page Footer */
        .page-footer {
            position: fixed;
            bottom: -10mm;
            left: 0;
            right: 0;
            font-size: 7.5px;
            color: #333333;
            border-top: 1px solid #000000;
            padding-top: 3px;
        }
    </style>
</head>
<body>

    @php
        $childCode = 'C' . str_pad((string) $child->id, 3, '0', STR_PAD_LEFT);
        $reportId = 'RPT-' . $childCode . '-' . now()->format('Ymd');
        $riskLevel = $latestScreening?->risk_level ?? $child->screening_status ?? 'Not Screened';
        $latestPct = $latestProgress ? number_format((float) $latestProgress->progress_percentage, 1) . '%' : '0.0%';
        $displayStart = $startDate === '2000-01-01' ? 'Initial Registration' : \Carbon\Carbon::parse($startDate)->format('d M Y');
        $displayEnd = \Carbon\Carbon::parse($endDate)->format('d M Y');
        $addressSource = $child->correspondence_address ? $child : $child->parent;
        $fullAddress = $addressSource?->correspondence_address
            ? trim($addressSource->correspondence_address . ', ' . $addressSource->postcode . ' ' . $addressSource->city . ', ' . $addressSource->state, ', ')
            : 'Johor Bahru, Johor';
    @endphp

    {{-- Top Confidentiality Classification --}}
    <div class="confidential-bar">
        SULIT / CONFIDENTIAL &mdash; DEVELOPMENTAL SCREENING &amp; CLINICAL REFERRAL RECORD (PDPA 2010)
    </div>

    {{-- Official Letterhead --}}
    <table class="letterhead">
        <tr>
            <td style="width: 60%;">
                <p class="org-title">AutiComm Developmental Assessment Report</p>
                <p class="org-sub">Early Autism Screening, AAC Communication &amp; Progress Monitoring Unit</p>
                <p class="org-ref">Reference Standard: JKM BPPOKU (Pindaan 2019) &amp; MOH M-CHAT-R Clinical Protocol</p>
            </td>
            <td class="doc-meta" style="width: 40%;">
                <div class="doc-type-box">Official Clinical Summary</div><br>
                <strong>Reference No.:</strong> {{ $reportId }}<br>
                <strong>Client ID:</strong> {{ $childCode }}<br>
                <strong>Review Period:</strong> {{ $displayStart }} &ndash; {{ $displayEnd }}<br>
                <strong>Date Generated:</strong> {{ now()->format('d/m/Y H:i') }}
            </td>
        </tr>
    </table>

    {{-- Executive Summary Table --}}
    <div class="section-title">Part I &mdash; Executive Assessment Summary</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 25%;">BPPOKU Registry Status</th>
                <th style="width: 25%;">Latest M-CHAT-R Score</th>
                <th style="width: 25%;">Milestone Progress Index</th>
                <th style="width: 25%;">AAC Board Engagement</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>{{ strtoupper($child->bppoku_status ?? 'Pending') }}</strong><br>
                    <span>Borang BPPOKU Bahagian A</span>
                </td>
                <td>
                    <strong>{{ $latestScreening ? $latestScreening->total_score . ' / 20' : 'N/A' }}</strong><br>
                    <span>Classification: <strong>{{ strtoupper($riskLevel) }}</strong></span>
                </td>
                <td>
                    <strong>{{ $latestPct }}</strong><br>
                    <span>Trend: {{ $latestProgress?->progress_trend ?? 'Baseline' }}</span>
                </td>
                <td>
                    <strong>{{ $totalTaps }} Total Taps</strong><br>
                    <span>Across {{ $communicationLogs->count() }} Logged Sessions</span>
                </td>
            </tr>
        </tbody>
    </table>

    {{-- Part II: Child & Guardian Biodata (Separated Fields) --}}
    <div class="section-title">Part II &mdash; Child &amp; Parent / Guardian Particulars (BPPOKU Bahagian A)</div>
    <table class="data-table">
        <tr>
            <th style="width: 22%;">Full Name (Child)</th>
            <td style="width: 28%;"><strong>{{ strtoupper($child->full_name) }}</strong></td>
            <th style="width: 22%;">MyKid / Birth Cert No.</th>
            <td style="width: 28%;">{{ $child->mykid_number }}</td>
        </tr>
        <tr>
            <th>Date of Birth</th>
            <td>{{ \Carbon\Carbon::parse($child->date_of_birth)->format('d/m/Y') }}</td>
            <th>Age</th>
            <td>{{ $child->ageInMonths() }} Months</td>
        </tr>
        <tr>
            <th>Gender</th>
            <td>{{ $child->gender }}</td>
            <th>Primary Language</th>
            <td>{{ $child->language_preference }}</td>
        </tr>
        <tr>
            <th>BPPOKU Status</th>
            <td><span class="status-text">{{ $child->bppoku_status }}</span></td>
            <th>Parent / Legal Guardian</th>
            <td>{{ $child->parent?->full_name ?? 'N/A' }} ({{ $child->parent?->relationship ?? 'Guardian' }})</td>
        </tr>
        <tr>
            <th>Telephone No.</th>
            <td>{{ $child->parent?->mobile_no ?? 'Not Provided' }}</td>
            <th>Residential Address</th>
            <td>{{ $fullAddress }}</td>
        </tr>
    </table>

    {{-- Part III: M-CHAT-R Screening Evaluation --}}
    <div class="section-title">Part III &mdash; M-CHAT-R Developmental Screening Result</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 16%;">Assessment Date</th>
                <th style="width: 13%;">Score</th>
                <th style="width: 18%;">Risk Tier</th>
                <th style="width: 15%;">Status</th>
                <th style="width: 38%;">Recommended Clinical Action</th>
            </tr>
        </thead>
        <tbody>
            @if ($latestScreening)
                @php
                    $actionText = match ($latestScreening->risk_level) {
                        'High Risk' => 'Immediate referral to Pediatrician / Child Psychiatrist and M-CHAT-R Follow-Up Interview.',
                        'Medium Risk' => 'Administer M-CHAT-R Follow-Up Interview; schedule developmental re-evaluation.',
                        default => 'Low risk; continue routine developmental surveillance at scheduled well-child visits.',
                    };
                @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($latestScreening->screening_datetime)->format('d/m/Y') }}</td>
                    <td><strong>{{ $latestScreening->total_score }} / 20</strong></td>
                    <td><span class="status-text">{{ $latestScreening->risk_level }}</span></td>
                    <td>{{ $latestScreening->screening_status }}</td>
                    <td>{{ $actionText }}</td>
                </tr>
            @else
                <tr>
                    <td colspan="5">No M-CHAT-R screening assessment has been recorded for this child.</td>
                </tr>
            @endif
        </tbody>
    </table>

    @if ($latestScreening?->clinical_remarks)
        <div class="remarks-box">
            <strong>Case Officer / Clinical Remarks:</strong> {{ $latestScreening->clinical_remarks }}
        </div>
    @endif

    {{-- Part IV: Developmental Milestone Progress --}}
    <div class="section-title">Part IV &mdash; Developmental Milestone Progress Log</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 15%;">Record Date</th>
                <th style="width: 22%;">Completion Index</th>
                <th style="width: 18%;">Observed Trend</th>
                <th style="width: 45%;">Clinical / Developmental Observation Note</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($progressRecords as $record)
                @php $pct = min(100, max(0, (float) $record->progress_percentage)); @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($record->record_date)->format('d/m/Y') }}</td>
                    <td>
                        <strong>{{ number_format($pct, 1) }}%</strong>
                        <div class="bar-track">
                            <div class="bar-fill" style="width: {{ $pct }}%;"></div>
                        </div>
                    </td>
                    <td>{{ $record->progress_trend }}</td>
                    <td>{{ $record->milestone_note }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No developmental milestone records logged within the selected reporting period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Part V: AAC Visual Communication Board Summary --}}
    <div class="section-title">Part V &mdash; AAC Visual Communication Board Engagement Summary</div>
    @if ($topCards->isNotEmpty())
        @php $maxCardTaps = max($topCards->max(), 1); @endphp
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 30%;">AAC Symbol / Card</th>
                    <th style="width: 45%;">Relative Usage Distribution</th>
                    <th style="width: 25%;">Frequency (Share)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($topCards as $cardName => $count)
                    @php $cardPct = round(($count / $maxCardTaps) * 100); @endphp
                    <tr>
                        <td><strong>{{ $cardName }}</strong></td>
                        <td>
                            <div class="bar-track">
                                <div class="bar-fill" style="width: {{ $cardPct }}%;"></div>
                            </div>
                        </td>
                        <td><strong>{{ $count }}</strong> taps ({{ $totalTaps > 0 ? round(($count / $totalTaps) * 100) : 0 }}%)</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <table class="data-table">
            <tr>
                <td>No AAC communication board interactions were recorded during this reporting period.</td>
            </tr>
        </table>
    @endif

    {{-- Clinical Disclaimer --}}
    <div class="disclaimer">
        <strong>CLINICAL SCREENING DISCLAIMER:</strong> The Modified Checklist for Autism in Toddlers, Revised (M-CHAT-R) is a validated parent-report developmental screening tool designed to identify children who may benefit from further diagnostic evaluation. A Medium-Risk or High-Risk score does <strong>not</strong> constitute a formal medical diagnosis of Autism Spectrum Disorder (ASD). This document is generated from verified records in the AutiComm Portal to support clinical referral and JKM BPPOKU documentation.
    </div>

    <div class="page-footer">
        AutiComm Reporting &amp; Analytics Subsystem (UC010) &bull; Ref: {{ $reportId }} &bull; Confidential Clinical Document &bull; Page 1 of 1
    </div>

</body>
</html>