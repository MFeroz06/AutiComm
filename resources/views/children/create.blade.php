@extends('layouts.app')

@section('title', 'Add Child Profile — AutiComm')
@section('header_title', 'Add Child Profile')
@section('header_subtitle', 'BPPOKU Pindaan 2019 — Bahagian A Child Particulars')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white border border-[#E2EBF2] rounded-xl shadow-sm p-6">
        @if ($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg text-sm mb-5">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('children.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Child's Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">MyKid Number</label>
                    <input type="text" name="mykid_number" value="{{ old('mykid_number') }}" placeholder="e.g. 240512-10-1234"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Date of Birth <span class="text-red-500">*</span></label>
                    <input type="date" name="date_of_birth" max="{{ now()->subDay()->format('Y-m-d') }}" value="{{ old('date_of_birth') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                    <p class="text-[11px] text-slate-500 mt-1">M-CHAT-R target age: 16–30 months.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Gender <span class="text-red-500">*</span></label>
                    <select name="gender" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-[#2482B2] focus:outline-none">
                        <option value="">-- Select Gender --</option>
                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nationality <span class="text-red-500">*</span></label>
                    <input type="text" name="nationality" value="{{ old('nationality', 'Malaysian') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Language Preference <span class="text-red-500">*</span></label>
                    <select name="language_preference" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-[#2482B2] focus:outline-none">
                        <option value="English" {{ old('language_preference') == 'English' ? 'selected' : '' }}>English</option>
                        <option value="Bahasa Melayu" {{ old('language_preference') == 'Bahasa Melayu' ? 'selected' : '' }}>Bahasa Melayu</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Education Category</label>
                    <select name="education_category"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-[#2482B2] focus:outline-none">
                        <option value="Not Yet Schooling" {{ old('education_category') == 'Not Yet Schooling' ? 'selected' : '' }}>Not Yet Schooling</option>
                        <option value="TASKA / Playschool" {{ old('education_category') == 'TASKA / Playschool' ? 'selected' : '' }}>TASKA / Playschool</option>
                        <option value="TADIKA / Kindergarten" {{ old('education_category') == 'TADIKA / Kindergarten' ? 'selected' : '' }}>TADIKA / Kindergarten</option>
                        <option value="PPKI / Special Education" {{ old('education_category') == 'PPKI / Special Education' ? 'selected' : '' }}>PPKI / Special Education</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">BPPOKU Registration Status</label>
                    <select name="bppoku_status"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-[#2482B2] focus:outline-none">
                        <option value="Not Applied" {{ old('bppoku_status') == 'Not Applied' ? 'selected' : '' }}>Not Applied</option>
                        <option value="Pending" {{ old('bppoku_status', 'Pending') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Approved" {{ old('bppoku_status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Correspondence Address <span class="text-red-500">*</span></label>
                    <textarea name="correspondence_address" rows="2" required
                              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">{{ old('correspondence_address', $parent->correspondence_address ?? '') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Postcode <span class="text-red-500">*</span></label>
                    <input type="text" name="postcode" value="{{ old('postcode', $parent->postcode ?? '') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">City <span class="text-red-500">*</span></label>
                    <input type="text" name="city" value="{{ old('city', $parent->city ?? '') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">State <span class="text-red-500">*</span></label>
                    <input type="text" name="state" value="{{ old('state', $parent->state ?? '') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                </div>

                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Medical Condition / Allergies / Notes</label>
                    <textarea name="medical_condition" rows="2" placeholder="Leave blank if none"
                              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">{{ old('medical_condition') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-[#E2EBF2]">
                <a href="{{ route('children.index') }}"
                   class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit"
                        class="bg-[#2482B2] hover:bg-[#1C6C96] text-white text-xs font-semibold px-5 py-2 rounded-lg shadow-sm transition">
                    Save Child Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection