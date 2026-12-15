<<<<<<< HEAD
﻿@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Write your module HTML here --}}
</div>
@endsection
=======
@extends('layouts.app')

@section('title', 'Notifications — AutiComm')
@section('header_title', 'Notifications & Reminders')
@section('header_subtitle', 'Unified inbox for M-CHAT-R screening results and Emergency SOS alerts')

@section('header_actions')
    @if($unreadCount > 0)
        <form method="POST" action="{{ route('notifications.readAll') }}">
            @csrf
            <button type="submit"
                    class="bg-[#2482B2] hover:bg-[#1C6C96] text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                Mark All as Read ({{ $unreadCount }})
            </button>
        </form>
    @endif
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-3">
    @forelse($notifications as $notif)
        @php
            $isEmergency = !is_null($notif->alertID);
        @endphp
        <div class="bg-white border {{ $isEmergency ? 'border-red-300 bg-red-50/40' : ($notif->isRead ? 'border-[#E2EBF2]' : 'border-[#2482B2] bg-[#F5FAFE]') }} rounded-2xl p-5 shadow-sm flex items-start justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    @if($isEmergency)
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-red-600 text-white">EMERGENCY SOS</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#D5E9F7] text-[#1B6B93]">SCREENING</span>
                    @endif

                    @if(!$notif->isRead)
                        <span class="w-2 h-2 rounded-full bg-[#2482B2]"></span>
                    @endif

                    <span class="text-xs text-slate-400">
                        {{ \Carbon\Carbon::parse($notif->createdDateTime)->format('d M Y, h:i A') }}
                    </span>
                </div>

                <p class="text-sm font-medium text-slate-900">{{ $notif->message }}</p>

                @if($notif->screeningID)
                    <div class="pt-1">
                        <a href="{{ route('screening.result', $notif->screeningID) }}" class="text-xs font-semibold text-[#2482B2] hover:underline">
                            View Screening Result &rarr;
                        </a>
                    </div>
                @endif
            </div>

            @if(!$notif->isRead)
                <form method="POST" action="{{ route('notifications.read', $notif->notificationID) }}" class="shrink-0">
                    @csrf
                    <button type="submit"
                            class="text-xs font-semibold text-slate-600 hover:text-[#2482B2] border border-[#CBDCE9] bg-white px-3 py-1.5 rounded-lg transition">
                        Mark Read
                    </button>
                </form>
            @else
                <span class="text-xs text-slate-400 shrink-0">Read</span>
            @endif
        </div>
    @empty
        <div class="bg-white border border-[#D6E6F2] rounded-2xl p-10 text-center text-sm text-slate-500">
            No notifications yet. Completed screenings and Emergency SOS triggers will appear here automatically.
        </div>
    @endforelse
</div>
@endsection
>>>>>>> yuan
