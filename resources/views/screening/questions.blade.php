@extends('layouts.app')

@section('title', 'Manage M-CHAT-R Questions — AutiComm')
@section('header_title', 'M-CHAT-R Question Bank (Admin)')
@section('header_subtitle', 'Create, edit, or delete screening questions and configure their risk-scoring answers')

@section('header_actions')
    <a href="{{ route('screening.index') }}"
       class="bg-white border border-[#CBDCE9] hover:bg-slate-50 text-slate-700 text-xs font-semibold px-4 py-2 rounded-lg transition">
        &larr; Back to Screening
    </a>
@endsection

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    @if($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-xl text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- CREATE: Add New Question Form -->
    <div class="bg-white border border-[#D6E6F2] rounded-2xl p-6 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-4">Add New Question</h2>

        <form method="POST" action="{{ route('screening.questions.store') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            @csrf
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Q#</label>
                <input type="number" name="questionNumber" min="1" value="{{ $questions->count() + 1 }}" required
                       class="w-full rounded-xl border border-[#CBDCE9] bg-[#F8FBFE] px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Page (1–4)</label>
                <select name="pageNumber" required
                        class="w-full rounded-xl border border-[#CBDCE9] bg-[#F8FBFE] px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                    @for($p = 1; $p <= 4; $p++)
                        <option value="{{ $p }}">Page {{ $p }}</option>
                    @endfor
                </select>
            </div>

            <div class="md:col-span-5">
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Question Text</label>
                <input type="text" name="questionText" placeholder="Enter M-CHAT-R question text..." required
                       class="w-full rounded-xl border border-[#CBDCE9] bg-[#F8FBFE] px-3 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
            </div>

            <div class="md:col-span-1">
                <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Risk Ans</label>
                <select name="riskAnswer" required
                        class="w-full rounded-xl border border-[#CBDCE9] bg-[#F8FBFE] px-2 py-2 text-sm focus:border-[#2482B2] focus:outline-none">
                    <option value="No">No</option>
                    <option value="Yes">Yes</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <button type="submit"
                        class="w-full bg-[#2482B2] hover:bg-[#1C6C96] text-white font-semibold text-sm py-2 px-4 rounded-xl shadow-sm transition">
                    + Add Question
                </button>
            </div>
        </form>
    </div>

    <!-- READ / UPDATE / DELETE: Question List -->
    <div class="bg-white border border-[#D6E6F2] rounded-2xl overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-[#E2EBF2] flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">All M-CHAT-R Questions</h3>
            <span class="text-xs font-semibold text-slate-500">{{ $questions->count() }} question(s)</span>
        </div>

        <div class="divide-y divide-[#E2EBF2]">
            @forelse($questions as $q)
                <div class="p-5 hover:bg-[#F9FCFF]">
                    <form method="POST" action="{{ route('screening.questions.update', $q->questionID) }}"
                          class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                        @csrf
                        @method('PUT')

                        <div class="md:col-span-1">
                            <label class="block text-[10px] font-semibold text-slate-400 uppercase md:hidden">Q#</label>
                            <input type="number" name="questionNumber" value="{{ $q->questionNumber }}" min="1" required
                                   class="w-full rounded-lg border border-[#CBDCE9] px-2.5 py-1.5 text-sm font-bold text-slate-800">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-semibold text-slate-400 uppercase md:hidden">Page</label>
                            <select name="pageNumber" required
                                    class="w-full rounded-lg border border-[#CBDCE9] px-2.5 py-1.5 text-sm text-slate-700">
                                @for($p = 1; $p <= 4; $p++)
                                    <option value="{{ $p }}" {{ $q->pageNumber == $p ? 'selected' : '' }}>Page {{ $p }}</option>
                                @endfor
                            </select>
                        </div>

                        <div class="md:col-span-6">
                            <label class="block text-[10px] font-semibold text-slate-400 uppercase md:hidden">Question Text</label>
                            <input type="text" name="questionText" value="{{ $q->questionText }}" required
                                   class="w-full rounded-lg border border-[#CBDCE9] px-3 py-1.5 text-sm text-slate-800">
                        </div>

                        <div class="md:col-span-1">
                            <label class="block text-[10px] font-semibold text-slate-400 uppercase md:hidden">Risk Answer</label>
                            <select name="riskAnswer" required
                                    class="w-full rounded-lg border border-[#CBDCE9] px-2 py-1.5 text-sm font-semibold {{ $q->riskAnswer === 'Yes' ? 'text-amber-700 bg-amber-50' : 'text-[#1B6B93] bg-[#EAF3FA]' }}">
                                <option value="No" {{ $q->riskAnswer === 'No' ? 'selected' : '' }}>No</option>
                                <option value="Yes" {{ $q->riskAnswer === 'Yes' ? 'selected' : '' }}>Yes</option>
                            </select>
                        </div>

                        <div class="md:col-span-2 flex items-center justify-end gap-2">
                            <button type="submit"
                                    class="bg-[#2482B2] hover:bg-[#1C6C96] text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                Save
                            </button>
                    </form>

                            <form method="POST" action="{{ route('screening.questions.destroy', $q->questionID) }}"
                                  onsubmit="return confirm('Delete Question #{{ $q->questionNumber }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">
                    No questions found in the database. Use the form above to add one.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection