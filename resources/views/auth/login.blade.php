@extends('layouts.app')

@section('title', 'Login — AutiComm')

@section('content')
<div class="max-w-md mx-auto mt-6">
    <div class="bg-white border border-[#D6E6F2] rounded-2xl shadow-sm overflow-hidden">
        <div class="bg-[#2482B2] px-6 py-5 text-white text-center">
            <h1 class="text-xl font-bold">AutiComm Login</h1>
            <p class="text-xs text-sky-100 mt-1">Autism Early Screening &amp; Communication Support</p>
        </div>

        <div class="p-6">
            @if (session('success'))
                <div class="bg-[#E3F6EC] border border-[#B7E4CC] text-[#1D7A4D] px-4 py-3 rounded-lg text-sm mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg text-sm mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                    <input id="password" type="password" name="password" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                </div>

                <div class="flex items-center gap-2">
                    <input id="remember" type="checkbox" name="remember" class="rounded border-slate-300 text-[#2482B2]">
                    <label for="remember" class="text-xs text-slate-600">Remember me</label>
                </div>

                <button type="submit"
                        class="w-full bg-[#2482B2] hover:bg-[#1C6C96] text-white font-semibold py-2.5 px-4 rounded-lg shadow-sm transition text-sm">
                    Log In
                </button>

                <p class="text-center text-xs text-slate-600 pt-2">
                    New Parent/Guardian?
                    <a href="{{ route('register') }}" class="text-[#2482B2] font-semibold hover:underline">Create an account</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection