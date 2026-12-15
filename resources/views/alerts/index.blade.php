<<<<<<< HEAD
﻿@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Write your module HTML here --}}
</div>
@endsection
=======
@extends('layouts.app')

@section('title', 'Emergency Alerts — AutiComm')
@section('header_title', 'Emergency SOS Alerts Log')
@section('header_subtitle', 'Real-time log of Emergency SOS alerts triggered from Child AAC Mode')

@section('header_actions')
    <form method="POST" action="{{ route('emergency.sos') }}">
        @csrf
        <input type="hidden" name="childID" value="1">
        <button type="submit"
                class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold px-4 py-2 rounded-lg shadow-sm transition">
            &#9888; Test Trigger SOS
        </button>
    </form>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-4">
    @if(session('sos_sent'))
        <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl text-sm font-semibold">
            {{ session('sos_sent') }}
        </div>
    @endif

    <div class="bg-white border border-[#D6E6F2] rounded-2xl overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-[#E2EBF2] flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Recorded Emergency Alerts</h3>
            <span class="text-xs font-semibold text-slate-500">{{ $alerts->count() }} alert(s)</span>
        </div>

        @if($alerts->isEmpty())
            <div class="p-8 text-center text-sm text-slate-500">
                No emergency alerts have been triggered yet.
            </div>
        @else
            <div class="divide-y divide-[#E2EBF2]">
                @foreach($alerts as $alert)
                    <div class="px-6 py-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-red-100 text-red-600 flex items-center justify-center font-bold">
                                !
                            </span>
                            <div>
                                <div class="text-sm font-bold text-slate-900">
                                    Emergency Alert #{{ $alert->alertID }} — Child ID #{{ $alert->childID }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    Triggered at {{ \Carbon\Carbon::parse($alert->alertDateTime)->format('d M Y, h:i:s A') }}
                                </div>
                            </div>
                        </div>

                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                            Dispatched
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
>>>>>>> yuan
