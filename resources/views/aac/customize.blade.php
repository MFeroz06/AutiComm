@extends('layouts.app')

@section('title', 'Customize AAC Buttons — AutiComm')
@section('header_title', 'Customize AAC Buttons')
@section('header_subtitle', 'Add, edit, or delete custom communication tiles for Child Mode (Parents/Guardians only).')

@section('header_actions')
    <a href="{{ route('aac.child') }}"
       class="bg-[#2482B2] hover:bg-[#1C6C96] text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-sm transition">
        Launch AAC Child Mode
    </a>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Validation Errors Summary --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-700 px-5 py-4 rounded-xl text-sm">
            <div class="font-bold mb-1">Please fix the following before saving:</div>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Add New Custom AAC Button Card --}}
    <section class="bg-white border border-[#D6E6F2] rounded-2xl shadow-sm overflow-hidden">
        <div class="bg-[#EAF3FA] border-b border-[#D6E6F2] px-6 py-4 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Add New Custom Communication Button</h2>
                <p class="text-xs text-slate-600 mt-0.5">Max 20 characters for label, JPG/PNG up to 2 MB (or pick an emoji), and optional audio up to 10 seconds.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('aac.buttons.store') }}" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf
            <input type="hidden" name="audio_duration" id="create_audio_duration" value="{{ old('audio_duration', '') }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Category --}}
                <div>
                    <label for="create_category_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Category <span class="text-red-500">*</span>
                    </label>
                    <select id="create_category_id" name="category_id" required
                            class="w-full rounded-xl border border-[#CBDCE9] bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#2482B2]">
                        <option value="">-- Select a category --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Button Label (Max 20 chars) --}}
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="create_button_label" class="block text-sm font-semibold text-slate-700">
                            Button Label <span class="text-red-500">*</span>
                        </label>
                        <span id="create_label_count" class="text-xs font-semibold text-slate-500">0 / 20</span>
                    </div>
                    <input type="text" id="create_button_label" name="button_label" maxlength="20" required
                           value="{{ old('button_label') }}"
                           placeholder="e.g., Want Noodles"
                           class="w-full rounded-xl border border-[#CBDCE9] px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#2482B2]">
                </div>
            </div>

            {{-- Icon Selection: Emoji OR Image Upload --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-1">
                <div class="bg-[#F8FBFD] border border-[#E2EBF2] rounded-xl p-4 space-y-3">
                    <label for="create_icon_emoji" class="block text-sm font-semibold text-slate-700">
                        Option A: Pick or Type an Emoji
                    </label>
                    <input type="text" id="create_icon_emoji" name="icon_emoji" maxlength="20"
                           value="{{ old('icon_emoji') }}"
                           placeholder="Tap an emoji below or paste one"
                           class="w-full rounded-xl border border-[#CBDCE9] bg-white px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#2482B2]">

                    @php
                        $quickEmojis = ['🍜', '🍗', '🍪', '🍌', '🧁', '🥤', '🍵', '😃', '😭', '😡', '😴', '🤗', '🤒', '🩹', '🎨', '🎵', '🚗', '📚', '🛁', '🏠', '🙏', '👍', '👎', '❤️'];
                    @endphp
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($quickEmojis as $emoji)
                            <button type="button"
                                    onclick="pickEmoji('create_icon_emoji', '{{ $emoji }}')"
                                    class="w-9 h-9 rounded-lg bg-white border border-[#D6E6F2] hover:bg-[#EAF3FA] hover:border-[#2482B2] text-lg flex items-center justify-center transition cursor-pointer">
                                {{ $emoji }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="bg-[#F8FBFD] border border-[#E2EBF2] rounded-xl p-4 space-y-3">
                    <label for="create_image_file" class="block text-sm font-semibold text-slate-700">
                        Option B: Upload Picture (JPG / PNG, max 2 MB)
                    </label>
                    <input type="file" id="create_image_file" name="image_file" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                           onchange="handleImageSelect(this, 'create_image_preview', 'create_image_error')"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EAF3FA] file:text-[#1B6B93] hover:file:bg-[#D5E9F7] cursor-pointer">
                    <p class="text-xs text-slate-500">If you upload an image, it takes priority over the emoji.</p>
                    <p id="create_image_error" class="hidden text-xs font-semibold text-red-600"></p>
                    <div id="create_image_preview" class="hidden pt-1">
                        <img src="" alt="Preview" class="w-20 h-20 object-cover rounded-xl border border-[#D6E6F2] bg-white">
                    </div>
                </div>
            </div>

            {{-- Optional Custom Audio (Upload or Record, Max 10s) --}}
            <div class="bg-[#F8FBFD] border border-[#E2EBF2] rounded-xl p-4 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label for="create_audio_file" class="block text-sm font-semibold text-slate-700">
                        Optional Custom Audio (Max 10 seconds)
                    </label>
                    <div class="flex items-center gap-2">
                        <button type="button" id="record_btn" onclick="toggleVoiceRecording()"
                                class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-[#EAF3FA] hover:bg-[#D5E9F7] text-[#1B6B93] border border-[#BBD8EC] transition cursor-pointer">
                            Record Voice (Max 10s)
                        </button>
                        <span id="record_timer" class="hidden text-xs font-bold text-red-600">0s / 10s</span>
                    </div>
                </div>

                <input type="file" id="create_audio_file" name="audio_file" accept="audio/*,.mp3,.wav,.ogg,.m4a,.webm"
                       onchange="handleAudioSelect(this, 'create_audio_duration', 'create_audio_preview', 'create_audio_error')"
                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EAF3FA] file:text-[#1B6B93] hover:file:bg-[#D5E9F7] cursor-pointer">
                <p class="text-xs text-slate-500">Leave blank if you don't need custom audio (Child Mode will display "Audio not available" or use Voice Assist if toggled on).</p>
                <p id="create_audio_error" class="hidden text-xs font-semibold text-red-600"></p>
                <audio id="create_audio_preview" controls class="hidden w-full max-w-md h-9"></audio>
            </div>

            {{-- Emergency Flag & Submit --}}
            <div class="flex flex-wrap items-center justify-between gap-4 pt-2 border-t border-[#E2EBF2]">
                <label class="inline-flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_emergency" value="1" {{ old('is_emergency') ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-red-600 focus:ring-red-500">
                    <span>Mark as <strong class="text-red-600">Emergency SOS</strong> button (triggers parent alert on tap)</span>
                </label>

                <button type="submit"
                        class="bg-[#2482B2] hover:bg-[#1C6C96] text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-sm transition cursor-pointer">
                    Save Custom Button
                </button>
            </div>
        </form>
    </section>

    {{-- Category Filter Bar --}}
    <div class="flex flex-wrap items-center gap-2">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider mr-1">Filter:</span>
        <a href="{{ route('aac.customize', ['category_id' => 'all']) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-semibold border transition {{ $selectedCategoryId === 'all' ? 'bg-[#2482B2] text-white border-[#1B6B93]' : 'bg-white text-slate-700 border-[#D6E6F2] hover:bg-[#EAF3FA]' }}">
            All Categories
        </a>
        @foreach($categories as $category)
            <a href="{{ route('aac.customize', ['category_id' => $category->id]) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold border transition {{ (string) $selectedCategoryId === (string) $category->id ? 'bg-[#2482B2] text-white border-[#1B6B93]' : 'bg-white text-slate-700 border-[#D6E6F2] hover:bg-[#EAF3FA]' }}">
                {{ $category->category_name }}
            </a>
        @endforeach
    </div>

    {{-- Section 1: Parent Custom Buttons (Editable & Deletable) --}}
    <section class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">
                Your Custom Buttons
                <span class="ml-1.5 text-xs font-semibold px-2.5 py-0.5 rounded-full bg-[#EAF3FA] text-[#1B6B93]">
                    {{ $customButtons->count() }}
                </span>
            </h2>
        </div>

        @if($customButtons->isEmpty())
            <div class="bg-white border border-dashed border-[#BBD8EC] rounded-2xl p-8 text-center">
                <p class="text-sm font-semibold text-slate-700">No custom communication buttons yet.</p>
                <p class="text-xs text-slate-500 mt-1">Use the form above to add personalized pictures and voice recordings for your child.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($customButtons as $button)
                    @php
                        $isImageFile = str_contains($button->image_path, '/');
                        $imageUrl = $isImageFile ? asset('storage/' . $button->image_path) : '';
                        $audioUrl = !empty($button->audio_path) ? asset('storage/' . $button->audio_path) : '';
                    @endphp
                    <div class="bg-white border {{ $button->is_emergency ? 'border-red-300' : 'border-[#D6E6F2]' }} rounded-2xl p-4 shadow-sm flex flex-col justify-between gap-4">
                        <div class="flex items-start gap-3.5">
                            <div class="w-16 h-16 rounded-xl bg-[#F4F8FB] border border-[#D6E6F2] flex items-center justify-center shrink-0 overflow-hidden">
                                @if($isImageFile)
                                    <img src="{{ $imageUrl }}" alt="{{ $button->button_label }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-3xl leading-none">{{ $button->image_path }}</span>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-bold text-slate-900 truncate">{{ $button->button_label }}</div>
                                <div class="flex flex-wrap gap-1.5 mt-1.5">
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-[#EAF3FA] text-[#1B6B93]">
                                        {{ $button->category?->category_name ?? 'Uncategorized' }}
                                    </span>
                                    @if($button->is_emergency)
                                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-red-100 text-red-700">
                                            Emergency SOS
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Audio Player or No Audio Badge --}}
                        <div>
                            @if($audioUrl)
                                <audio controls class="w-full h-8">
                                    <source src="{{ $audioUrl }}">
                                </audio>
                            @else
                                <div class="text-[11px] text-slate-400 italic">No custom audio attached</div>
                            @endif
                        </div>

                        {{-- Edit & Delete Actions --}}
                        <div class="flex items-center gap-2 pt-2 border-t border-[#EEF4F9]">
                            <button type="button"
                                    data-id="{{ $button->id }}"
                                    data-category-id="{{ $button->category_id }}"
                                    data-label="{{ $button->button_label }}"
                                    data-image-path="{{ $button->image_path }}"
                                    data-is-image-file="{{ $isImageFile ? '1' : '0' }}"
                                    data-image-url="{{ $imageUrl }}"
                                    data-has-audio="{{ $audioUrl ? '1' : '0' }}"
                                    data-audio-url="{{ $audioUrl }}"
                                    data-is-emergency="{{ $button->is_emergency ? '1' : '0' }}"
                                    onclick="openEditModal(this)"
                                    class="flex-1 text-xs font-semibold px-3 py-2 rounded-lg bg-[#EAF3FA] hover:bg-[#D5E9F7] text-[#1B6B93] transition cursor-pointer">
                                Edit
                            </button>

                            <form method="POST" action="{{ route('aac.buttons.destroy', $button) }}"
                                  onsubmit="return confirm('Delete custom button &quot;{{ addslashes($button->button_label) }}&quot;? This cannot be undone.');"
                                  class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full text-xs font-semibold px-3 py-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 transition cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Section 2: System Default Buttons (Read-Only per BR-M5-03) --}}
    <section class="space-y-3 pt-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-slate-900">
                    Default System Buttons
                    <span class="ml-1.5 text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-200 text-slate-700">
                        {{ $defaultButtons->count() }}
                    </span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Default buttons are always available in Child Mode and cannot be edited or deleted.</p>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
            @foreach($defaultButtons as $button)
                <div class="bg-white/80 border {{ $button->is_emergency ? 'border-red-200 bg-red-50/40' : 'border-[#E2EBF2]' }} rounded-2xl p-3.5 flex flex-col items-center text-center gap-2">
                    <span class="text-3xl leading-none">{{ $button->image_path }}</span>
                    <div class="text-xs font-bold {{ $button->is_emergency ? 'text-red-700' : 'text-slate-800' }}">
                        {{ $button->button_label }}
                    </div>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $button->is_emergency ? 'bg-red-100 text-red-700' : 'bg-[#EAF3FA] text-[#1B6B93]' }}">
                        {{ $button->category?->category_name }}
                    </span>
                    <span class="text-[10px] font-medium text-slate-400">System Default</span>
                </div>
            @endforeach
        </div>
    </section>
</div>

{{-- Edit Custom Button Modal --}}
<div id="editModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white border border-[#D6E6F2] rounded-2xl shadow-xl w-full max-w-xl max-h-[90vh] overflow-y-auto">
        <div class="bg-[#EAF3FA] border-b border-[#D6E6F2] px-6 py-4 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Edit Custom AAC Button</h3>
            <button type="button" onclick="closeEditModal()" class="text-slate-500 hover:text-slate-800 text-xl font-bold leading-none cursor-pointer">&times;</button>
        </div>

        <form id="editButtonForm" method="POST" action="" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="audio_duration" id="edit_audio_duration" value="">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="edit_category_id" class="block text-sm font-semibold text-slate-700 mb-1">Category *</label>
                    <select id="edit_category_id" name="category_id" required
                            class="w-full rounded-xl border border-[#CBDCE9] px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#2482B2]">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="edit_button_label" class="block text-sm font-semibold text-slate-700">Button Label *</label>
                        <span id="edit_label_count" class="text-xs font-semibold text-slate-500">0 / 20</span>
                    </div>
                    <input type="text" id="edit_button_label" name="button_label" maxlength="20" required
                           class="w-full rounded-xl border border-[#CBDCE9] px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#2482B2]">
                </div>
            </div>

            {{-- Current Icon Preview & Replacement --}}
            <div class="bg-[#F8FBFD] border border-[#E2EBF2] rounded-xl p-4 space-y-3">
                <div class="flex items-center gap-3">
                    <div id="edit_current_icon" class="w-12 h-12 rounded-xl bg-white border border-[#D6E6F2] flex items-center justify-center text-2xl overflow-hidden shrink-0"></div>
                    <div class="text-xs text-slate-600">
                        <div class="font-semibold text-slate-800">Current Icon</div>
                        <div>Leave both fields below blank to keep this icon, or enter a new emoji / upload a new JPG/PNG (max 2 MB).</div>
                    </div>
                </div>

                <div>
                    <label for="edit_icon_emoji" class="block text-xs font-semibold text-slate-700 mb-1">Replace with Emoji</label>
                    <input type="text" id="edit_icon_emoji" name="icon_emoji" maxlength="20" placeholder="Optional new emoji"
                           class="w-full rounded-xl border border-[#CBDCE9] bg-white px-3 py-2 text-sm text-slate-800">
                </div>

                <div>
                    <label for="edit_image_file" class="block text-xs font-semibold text-slate-700 mb-1">Or Upload New Picture (JPG / PNG, max 2 MB)</label>
                    <input type="file" id="edit_image_file" name="image_file" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                           onchange="handleImageSelect(this, 'edit_image_preview', 'edit_image_error')"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EAF3FA] file:text-[#1B6B93] cursor-pointer">
                    <p id="edit_image_error" class="hidden text-xs font-semibold text-red-600 mt-1"></p>
                    <div id="edit_image_preview" class="hidden mt-2">
                        <img src="" alt="New preview" class="w-16 h-16 object-cover rounded-xl border border-[#D6E6F2]">
                    </div>
                </div>
            </div>

            {{-- Replace or Remove Audio --}}
            <div class="bg-[#F8FBFD] border border-[#E2EBF2] rounded-xl p-4 space-y-2.5">
                <label for="edit_audio_file" class="block text-xs font-semibold text-slate-700">Replace Audio (Optional, max 10 seconds)</label>
                <div id="edit_existing_audio_wrap" class="hidden space-y-2">
                    <audio id="edit_existing_audio_player" controls class="w-full h-8"></audio>
                    <label class="inline-flex items-center gap-2 text-xs text-red-600 font-semibold cursor-pointer">
                        <input type="checkbox" id="edit_remove_audio" name="remove_audio" value="1" class="rounded border-red-300 text-red-600">
                        <span>Remove existing audio</span>
                    </label>
                </div>

                <input type="file" id="edit_audio_file" name="audio_file" accept="audio/*,.mp3,.wav,.ogg,.m4a,.webm"
                       onchange="handleAudioSelect(this, 'edit_audio_duration', 'edit_audio_preview', 'edit_audio_error')"
                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EAF3FA] file:text-[#1B6B93] cursor-pointer">
                <p id="edit_audio_error" class="hidden text-xs font-semibold text-red-600"></p>
                <audio id="edit_audio_preview" controls class="hidden w-full h-8"></audio>
            </div>

            <label class="inline-flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                <input type="checkbox" id="edit_is_emergency" name="is_emergency" value="1"
                       class="w-4 h-4 rounded border-slate-300 text-red-600 focus:ring-red-500">
                <span>Mark as <strong class="text-red-600">Emergency SOS</strong> button</span>
            </label>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#E2EBF2]">
                <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-xl text-sm font-semibold text-white bg-[#2482B2] hover:bg-[#1C6C96] transition cursor-pointer">
                    Update Button
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const UPDATE_BASE_URL = @json(url('/aac/buttons'));

    // Live character counter helper (max 20 chars)
    function bindCharCounter(inputId, countId) {
        const input = document.getElementById(inputId);
        const counter = document.getElementById(countId);
        if (!input || !counter) return;

        const update = () => {
            counter.textContent = `${input.value.length} / 20`;
        };
        input.addEventListener('input', update);
        update();
    }

    bindCharCounter('create_button_label', 'create_label_count');
    bindCharCounter('edit_button_label', 'edit_label_count');

    function pickEmoji(inputId, emoji) {
        const input = document.getElementById(inputId);
        if (input) {
            input.value = emoji;
            input.focus();
        }
    }

    // Client-side JPG/PNG & 2MB validation + preview
    function handleImageSelect(input, previewContainerId, errorId) {
        const previewWrap = document.getElementById(previewContainerId);
        const errorEl = document.getElementById(errorId);
        errorEl.classList.add('hidden');
        errorEl.textContent = '';

        const file = input.files?.[0];
        if (!file) {
            previewWrap.classList.add('hidden');
            return;
        }

        const allowedTypes = ['image/jpeg', 'image/png'];
        if (!allowedTypes.includes(file.type)) {
            errorEl.textContent = 'Only JPG and PNG image files are allowed.';
            errorEl.classList.remove('hidden');
            input.value = '';
            previewWrap.classList.add('hidden');
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            errorEl.textContent = 'Image exceeds the 2 MB maximum size limit.';
            errorEl.classList.remove('hidden');
            input.value = '';
            previewWrap.classList.add('hidden');
            return;
        }

        const img = previewWrap.querySelector('img');
        img.src = URL.createObjectURL(file);
        previewWrap.classList.remove('hidden');
    }

    // Client-side audio duration check (max 10s) + preview
    function handleAudioSelect(input, durationInputId, previewAudioId, errorId) {
        const durationInput = document.getElementById(durationInputId);
        const previewAudio = document.getElementById(previewAudioId);
        const errorEl = document.getElementById(errorId);

        errorEl.classList.add('hidden');
        errorEl.textContent = '';
        durationInput.value = '';

        const file = input.files?.[0];
        if (!file) {
            previewAudio.classList.add('hidden');
            previewAudio.removeAttribute('src');
            return;
        }

        const objectUrl = URL.createObjectURL(file);
        const probe = new Audio(objectUrl);

        probe.addEventListener('loadedmetadata', () => {
            if (isFinite(probe.duration) && probe.duration > 10.5) {
                errorEl.textContent = `Audio is ${probe.duration.toFixed(1)}s long. Maximum allowed duration is 10 seconds.`;
                errorEl.classList.remove('hidden');
                input.value = '';
                durationInput.value = '';
                previewAudio.classList.add('hidden');
                URL.revokeObjectURL(objectUrl);
                return;
            }

            if (isFinite(probe.duration)) {
                durationInput.value = probe.duration.toFixed(2);
            }
            previewAudio.src = objectUrl;
            previewAudio.classList.remove('hidden');
        });

        probe.addEventListener('error', () => {
            // Still allow browser upload if codec metadata couldn't be probed locally
            previewAudio.src = objectUrl;
            previewAudio.classList.remove('hidden');
        });
    }

    // Built-in 10-second Voice Recorder for Add Form
    let mediaRecorder = null;
    let recordedChunks = [];
    let recordInterval = null;
    let recordSeconds = 0;

    async function toggleVoiceRecording() {
        const btn = document.getElementById('record_btn');
        const timerEl = document.getElementById('record_timer');
        const errorEl = document.getElementById('create_audio_error');
        const fileInput = document.getElementById('create_audio_file');
        const durationInput = document.getElementById('create_audio_duration');
        const previewAudio = document.getElementById('create_audio_preview');

        errorEl.classList.add('hidden');

        if (mediaRecorder && mediaRecorder.state === 'recording') {
            mediaRecorder.stop();
            return;
        }

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia || typeof MediaRecorder === 'undefined') {
            errorEl.textContent = 'Voice recording is not supported in this browser. Please upload an audio file instead.';
            errorEl.classList.remove('hidden');
            return;
        }

        try {
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            recordedChunks = [];
            recordSeconds = 0;

            mediaRecorder = new MediaRecorder(stream);

            mediaRecorder.ondataavailable = (event) => {
                if (event.data && event.data.size > 0) {
                    recordedChunks.push(event.data);
                }
            };

            mediaRecorder.onstop = () => {
                clearInterval(recordInterval);
                stream.getTracks().forEach((track) => track.stop());

                btn.textContent = 'Record Voice (Max 10s)';
                btn.classList.remove('bg-red-600', 'text-white', 'border-red-700');
                btn.classList.add('bg-[#EAF3FA]', 'text-[#1B6B93]', 'border-[#BBD8EC]');
                timerEl.classList.add('hidden');

                if (!recordedChunks.length) return;

                const blob = new Blob(recordedChunks, { type: 'audio/webm' });
                const file = new File([blob], `aac-voice-${Date.now()}.webm`, { type: 'audio/webm' });

                const dt = new DataTransfer();
                dt.items.add(file);
                fileInput.files = dt.files;

                durationInput.value = String(Math.min(10, Math.max(1, recordSeconds)));
                previewAudio.src = URL.createObjectURL(blob);
                previewAudio.classList.remove('hidden');
            };

            mediaRecorder.start();
            btn.textContent = 'Stop Recording';
            btn.classList.remove('bg-[#EAF3FA]', 'text-[#1B6B93]', 'border-[#BBD8EC]');
            btn.classList.add('bg-red-600', 'text-white', 'border-red-700');

            timerEl.textContent = '0s / 10s';
            timerEl.classList.remove('hidden');

            recordInterval = setInterval(() => {
                recordSeconds += 1;
                timerEl.textContent = `${recordSeconds}s / 10s`;
                if (recordSeconds >= 10 && mediaRecorder.state === 'recording') {
                    mediaRecorder.stop();
                }
            }, 1000);
        } catch (err) {
            errorEl.textContent = 'Microphone permission was denied. Please allow mic access or upload an audio file.';
            errorEl.classList.remove('hidden');
        }
    }

    // Edit Modal Controls
    function openEditModal(btn) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editButtonForm');

        const id = btn.dataset.id;
        const categoryId = btn.dataset.categoryId;
        const label = btn.dataset.label || '';
        const imagePath = btn.dataset.imagePath || '';
        const isImageFile = btn.dataset.isImageFile === '1';
        const imageUrl = btn.dataset.imageUrl || '';
        const hasAudio = btn.dataset.hasAudio === '1';
        const audioUrl = btn.dataset.audioUrl || '';
        const isEmergency = btn.dataset.isEmergency === '1';

        form.action = `${UPDATE_BASE_URL}/${id}`;
        document.getElementById('edit_category_id').value = categoryId;

        const labelInput = document.getElementById('edit_button_label');
        labelInput.value = label;
        document.getElementById('edit_label_count').textContent = `${label.length} / 20`;

        const currentIconWrap = document.getElementById('edit_current_icon');
        if (isImageFile && imageUrl) {
            currentIconWrap.innerHTML = `<img src="${imageUrl}" alt="Current icon" class="w-full h-full object-cover">`;
            document.getElementById('edit_icon_emoji').value = '';
        } else {
            currentIconWrap.textContent = imagePath;
            document.getElementById('edit_icon_emoji').value = imagePath;
        }

        // Reset file inputs & previews
        document.getElementById('edit_image_file').value = '';
        document.getElementById('edit_image_preview').classList.add('hidden');
        document.getElementById('edit_image_error').classList.add('hidden');

        document.getElementById('edit_audio_file').value = '';
        document.getElementById('edit_audio_duration').value = '';
        document.getElementById('edit_audio_preview').classList.add('hidden');
        document.getElementById('edit_audio_error').classList.add('hidden');

        const existingAudioWrap = document.getElementById('edit_existing_audio_wrap');
        const existingAudioPlayer = document.getElementById('edit_existing_audio_player');
        document.getElementById('edit_remove_audio').checked = false;

        if (hasAudio && audioUrl) {
            existingAudioPlayer.src = audioUrl;
            existingAudioWrap.classList.remove('hidden');
        } else {
            existingAudioPlayer.removeAttribute('src');
            existingAudioWrap.classList.add('hidden');
        }

        document.getElementById('edit_is_emergency').checked = isEmergency;
        modal.classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    // Close modal on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeEditModal();
        }
    });
</script>
@endpush