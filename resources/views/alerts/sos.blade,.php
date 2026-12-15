@extends('layouts.app')

@section('title', 'Emergency SOS — AutiComm')
@section('header_title', 'Emergency SOS Dispatch')
@section('header_subtitle', 'Send an immediate high-priority alert to the Parent/Guardian and NGO dashboard')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    @if(session('sos_sent'))
        <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl text-sm font-semibold">
            {{ session('sos_sent') }}
        </div>
    @endif

    <div class="bg-white border border-red-200 rounded-2xl p-8 text-center shadow-sm space-y-4">
        <div class="w-16 h-16 rounded-full bg-red-100 text-red-600 flex items-center justify-center text-3xl font-extrabold mx-auto">
            &#9888;
        </div>
        <h2 class="text-xl font-bold text-slate-900">Need Immediate Assistance?</h2>
        <p class="text-sm text-slate-600">
            Pressing the button below immediately records an Emergency SOS Alert and delivers an urgent notification to the Parent/Guardian inbox.
        </p>

        <form method="POST" action="{{ route('emergency.sos') }}" class="pt-2">
            @csrf
            <input type="hidden" name="childID" value="1">
            <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold text-base py-4 rounded-2xl shadow-md transition">
                SEND EMERGENCY SOS NOW
            </button>
        </form>

        <div class="pt-2">
            <a href="{{ route('alerts.index') }}" class="text-xs font-semibold text-[#2482B2] hover:underline">
                View Full Emergency Alert Log &rarr;
            </a>
        </div>
    </div>
</div>
@endsection