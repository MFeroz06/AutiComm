@extends('layouts.app')

@section('title', 'Welcome — AutiComm')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-[#E2EBF2] p-10 text-center max-w-2xl mx-auto mt-10">
    <h1 class="text-3xl font-bold text-[#2482B2] mb-3">Welcome to AutiComm</h1>
    <p class="text-slate-600 mb-6">
        Autism Early Screening &amp; Support System &mdash; M-CHAT-R Screening, Progress Tracking, and AAC Communication Board.
    </p>

    <div class="flex justify-center gap-4">
        @guest
            <a href="{{ route('login') }}" class="bg-[#2482B2] hover:bg-[#1C6C96] text-white font-semibold px-6 py-2.5 rounded-lg shadow-sm transition">
                Login
            </a>
            <a href="{{ route('register') }}" class="bg-[#EAF3FA] hover:bg-[#D5E9F7] text-[#1B6B93] font-semibold px-6 py-2.5 rounded-lg transition">
                Register as Parent
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="bg-[#2482B2] hover:bg-[#1C6C96] text-white font-semibold px-6 py-2.5 rounded-lg shadow-sm transition">
                Go to Dashboard
            </a>
        @endguest
    </div>
</div>
@endsection