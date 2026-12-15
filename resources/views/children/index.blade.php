@extends('layouts.app')

@section('title', 'Child Profiles — AutiComm')
@section('header_title', 'Child Profiles')
@section('header_subtitle', 'Manage child records and BPPOKU Bahagian A details')

@section('header_actions')
    @if (Auth::user()->isParent())
        <a href="{{ route('children.create') }}"
           class="bg-[#2482B2] hover:bg-[#1C6C96] text-white text-xs font-semibold px-4 py-2 rounded-lg shadow-sm transition">
            + Add Child Profile
        </a>
    @endif
@endsection

@section('content')
<div class="bg-white border border-[#E2EBF2] rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F4F8FB] text-xs uppercase text-slate-500 border-b border-[#E2EBF2]">
                <tr>
                    <th class="px-5 py-3">Full Name</th>
                    <th class="px-5 py-3">MyKid No.</th>
                    <th class="px-5 py-3">DOB (Age)</th>
                    <th class="px-5 py-3">Gender</th>
                    <th class="px-5 py-3">M-CHAT-R Status</th>
                    <th class="px-5 py-3">BPPOKU Status</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2EBF2]">
                @forelse ($children as $child)
                    @php
                        $months = $child->ageInMonths();
                        $badgeColor = match($child->screening_status) {
                            'High Risk' => 'bg-red-100 text-red-700',
                            'Medium Risk' => 'bg-amber-100 text-amber-700',
                            'Low Risk' => 'bg-emerald-100 text-emerald-700',
                            default => 'bg-slate-100 text-slate-600',
                        };
                    @endphp
                    <tr class="{{ ! $child->is_active ? 'bg-slate-50 opacity-60' : 'hover:bg-slate-50' }}">
                        <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $child->full_name }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $child->mykid_number ?? 'N/A' }}</td>
                        <td class="px-5 py-3.5 text-slate-600">
                            {{ $child->date_of_birth->format('d M Y') }}
                            <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-sky-100 text-[#1B6B93]">
                                {{ $months }} mos
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $child->gender }}</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeColor }}">
                                {{ $child->screening_status }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $child->bppoku_status }}</td>
                        <td class="px-5 py-3.5">
                            @if ($child->is_active)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Active</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-200 text-slate-600">Inactive</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('children.edit', $child) }}"
                               class="inline-block text-xs font-semibold text-[#2482B2] hover:underline">
                                Edit
                            </a>

                            @if ($child->is_active)
                                <form action="{{ route('children.deactivate', $child) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Deactivate this child profile? Historical records will be preserved.');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">
                                        Deactivate
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('children.activate', $child) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-semibold text-emerald-600 hover:underline">
                                        Reactivate
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-sm text-slate-500">
                            No child profiles found. Click <strong>+ Add Child Profile</strong> to register a child.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection