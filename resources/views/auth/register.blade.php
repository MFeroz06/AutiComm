@extends('layouts.app')

@section('title', 'Register — AutiComm')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white border border-[#D6E6F2] rounded-2xl shadow-sm overflow-hidden">
        <div class="bg-[#2482B2] px-6 py-5 text-white">
            <h1 class="text-xl font-bold">Parent / Guardian Registration</h1>
            <p class="text-xs text-sky-100 mt-1">Create an AutiComm account to manage child profiles, M-CHAT-R screenings, and AAC support.</p>
        </div>

        <div class="p-6">
            @if ($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg text-sm mb-5">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <div>
                    <h2 class="text-sm font-bold text-[#1B6B93] uppercase tracking-wider border-b border-[#D6E6F2] pb-2 mb-4">
                        1. Account Credentials
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name (as per MyKad / Passport) <span class="text-red-500">*</span></label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                            <p class="text-[11px] text-slate-500 mt-1">Minimum 8 characters with letters and numbers.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Confirm Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password_confirmation" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="text-sm font-bold text-[#1B6B93] uppercase tracking-wider border-b border-[#D6E6F2] pb-2 mb-4">
                        2. Parent / Guardian Information (BPPOKU Bahagian A)
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">MyKad / Passport Number</label>
                            <input type="text" name="mykad_passport_number" value="{{ old('mykad_passport_number') }}" placeholder="e.g. 900101-14-5678"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Mobile Phone Number <span class="text-red-500">*</span></label>
                            <input type="text" name="mobile_no" value="{{ old('mobile_no') }}" placeholder="e.g. 012-3456789" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Relationship to Child <span class="text-red-500">*</span></label>
                            <select name="relationship" required
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-[#2482B2] focus:outline-none">
                                <option value="">-- Select Relationship --</option>
                                <option value="Mother" {{ old('relationship') == 'Mother' ? 'selected' : '' }}>Mother</option>
                                <option value="Father" {{ old('relationship') == 'Father' ? 'selected' : '' }}>Father</option>
                                <option value="Legal Guardian" {{ old('relationship') == 'Legal Guardian' ? 'selected' : '' }}>Legal Guardian</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nationality <span class="text-red-500">*</span></label>
                            <input type="text" name="nationality" value="{{ old('nationality', 'Malaysian') }}" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Occupation</label>
                            <input type="text" name="occupation" value="{{ old('occupation') }}"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Monthly Household Income Range</label>
                            <select name="salary_range"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-[#2482B2] focus:outline-none">
                                <option value="">-- Select Income Range --</option>
                                <option value="Below RM 2,500 (B40)" {{ old('salary_range') == 'Below RM 2,500 (B40)' ? 'selected' : '' }}>Below RM 2,500 (B40)</option>
                                <option value="RM 2,500 - RM 4,849 (B40)" {{ old('salary_range') == 'RM 2,500 - RM 4,849 (B40)' ? 'selected' : '' }}>RM 2,500 - RM 4,849 (B40)</option>
                                <option value="RM 4,850 - RM 10,959 (M40)" {{ old('salary_range') == 'RM 4,850 - RM 10,959 (M40)' ? 'selected' : '' }}>RM 4,850 - RM 10,959 (M40)</option>
                                <option value="Above RM 10,960 (T20)" {{ old('salary_range') == 'Above RM 10,960 (T20)' ? 'selected' : '' }}>Above RM 10,960 (T20)</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Correspondence Address</label>
                            <textarea name="correspondence_address" rows="2"
                                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">{{ old('correspondence_address') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Postcode</label>
                            <input type="text" name="postcode" value="{{ old('postcode') }}"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">City</label>
                            <input type="text" name="city" value="{{ old('city') }}"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">State</label>
                            <input type="text" name="state" value="{{ old('state') }}"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                        </div>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-[#2482B2] hover:bg-[#1C6C96] text-white font-semibold py-2.5 px-4 rounded-lg shadow-sm transition text-sm">
                    Register Account
                </button>

                <p class="text-center text-xs text-slate-600">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-[#2482B2] font-semibold hover:underline">Log in here</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection