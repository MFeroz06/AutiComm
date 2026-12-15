@extends('layouts.child')

@section('title', 'AutiComm — AAC Child Mode')

@section('header_controls')
    {{-- Child Selector (when parent has multiple active children) --}}
    @if($children->count() > 1)
        <form method="GET" action="{{ route('aac.child') }}" class="flex items-center gap-2">
            <label for="child_switcher" class="text-xs font-semibold text-slate-600 hidden sm:inline">Child:</label>
            <select id="child_switcher" name="child_id" onchange="this.form.submit()"
                    class="text-sm font-semibold bg-[#EAF3FA] border border-[#BBD8EC] text-[#1B6B93] rounded-xl px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-[#2482B2]">
                @foreach($children as $child)
                    <option value="{{ $child->id }}" {{ $child->id === $activeChild->id ? 'selected' : '' }}>
                        {{ $child->full_name }}
                    </option>
                @endforeach
            </select>
        </form>
    @else
        <span class="text-sm font-semibold bg-[#EAF3FA] border border-[#D6E6F2] text-[#1B6B93] px-3 py-1.5 rounded-xl">
            {{ $activeChild->full_name }}
        </span>
    @endif

    {{-- Controlled Volume Slider (sensory-friendly default: 70%) --}}
    <div class="flex items-center gap-2 bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5">
        <span class="text-xs font-semibold text-slate-600" aria-hidden="true">Vol</span>
        <input id="aac-volume" type="range" min="0" max="100" value="70"
               aria-label="Audio Volume"
               class="w-20 sm:w-24 accent-[#2482B2] cursor-pointer">
        <span id="aac-volume-label" class="text-xs font-bold text-slate-700 w-8 text-right">70%</span>
    </div>

    {{-- Optional Browser Voice Assist (off by default so "Audio not available" displays strictly when no audio file is attached) --}}
    <button type="button" id="tts-toggle-btn"
            class="text-xs font-semibold px-3 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 transition">
        Voice Assist: OFF
    </button>
@endsection

@section('content')
<div class="space-y-5">

    {{-- Top Row: Communication Feedback Display + Always-Reachable 1-Tap Emergency SOS --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 items-stretch">
        {{-- Active Tap Feedback Banner --}}
        <div id="feedback-bar"
             class="lg:col-span-3 bg-white border-2 border-[#D6E6F2] rounded-2xl px-5 py-4 flex items-center justify-between gap-4 shadow-sm transition-colors">
            <div class="flex items-center gap-4 min-w-0">
                <div id="feedback-icon"
                     class="w-14 h-14 rounded-2xl bg-[#EAF3FA] border border-[#D6E6F2] flex items-center justify-center text-3xl shrink-0 overflow-hidden">
                    &#128172;
                </div>
                <div class="min-w-0">
                    <div id="feedback-title" class="text-xl sm:text-2xl font-extrabold text-slate-900 truncate">
                        Tap a picture to communicate
                    </div>
                    <div id="feedback-subtitle" class="text-sm font-medium text-slate-500 mt-0.5">
                        Communicating as {{ $activeChild->full_name }}
                    </div>
                </div>
            </div>
            <span id="feedback-badge"
                  class="hidden shrink-0 text-xs font-bold px-3 py-1.5 rounded-full bg-[#EAF3FA] text-[#1B6B93]">
                Ready
            </span>
        </div>

        {{-- Dedicated 1-Tap Emergency SOS Button (UC009 / BR-M5-07) --}}
        @if($emergencyButton)
            <button type="button"
                    data-button-id="{{ $emergencyButton->id }}"
                    data-label="{{ $emergencyButton->button_label }}"
                    data-image="{{ $emergencyButton->image_path }}"
                    data-is-image-file="{{ str_contains($emergencyButton->image_path, '/') ? '1' : '0' }}"
                    data-image-url="{{ str_contains($emergencyButton->image_path, '/') ? asset('storage/' . $emergencyButton->image_path) : '' }}"
                    data-is-emergency="1"
                    onclick="handleTileTap(this)"
                    class="aac-tile-btn bg-red-600 hover:bg-red-700 active:scale-95 text-white rounded-2xl px-5 py-4 flex items-center justify-center gap-3 shadow-md border-2 border-red-700 transition cursor-pointer focus:outline-none focus:ring-4 focus:ring-red-300">
                <span class="text-3xl leading-none" aria-hidden="true">&#127384;</span>
                <div class="text-left">
                    <div class="text-lg font-extrabold leading-tight">Emergency SOS</div>
                    <div class="text-xs font-medium text-red-100">Tap once to alert parent</div>
                </div>
            </button>
        @endif
    </div>

    {{-- Load Error State (US011 Exception Flow) --}}
    @if($loadError)
        <div class="bg-red-50 border-2 border-red-200 rounded-2xl p-6 text-center space-y-3">
            <div class="text-lg font-bold text-red-700">{{ $loadError }}</div>
            <a href="{{ route('aac.child', ['child_id' => $activeChild->id]) }}"
               class="inline-block bg-red-600 hover:bg-red-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition">
                Try Again
            </a>
        </div>
    @else
        {{-- Category Filter Tabs (5 Default Categories + All) --}}
        @php
            $categoryEmojis = [
                'Food' => '🍽️',
                'Drink' => '💧',
                'Feelings' => '😊',
                'Pain' => '🤕',
                'Activities' => '🧸',
            ];
        @endphp

        <div class="flex flex-wrap gap-2.5" role="tablist" aria-label="AAC Categories">
            <button type="button"
                    data-category="all"
                    onclick="selectCategory('all', this)"
                    class="category-tab px-5 py-3 rounded-2xl text-base font-bold border-2 transition cursor-pointer {{ $selectedCategoryId === 'all' ? 'bg-[#2482B2] text-white border-[#1B6B93] shadow-sm' : 'bg-white text-slate-700 border-[#D6E6F2] hover:bg-[#EAF3FA]' }}">
                All
            </button>

            @foreach($categories as $category)
                @php
                    $isActiveTab = (string) $selectedCategoryId === (string) $category->id;
                    $catIcon = $categoryEmojis[$category->category_name] ?? '📌';
                @endphp
                <button type="button"
                        data-category="{{ $category->id }}"
                        onclick="selectCategory('{{ $category->id }}', this)"
                        class="category-tab px-5 py-3 rounded-2xl text-base font-bold border-2 flex items-center gap-2 transition cursor-pointer {{ $isActiveTab ? 'bg-[#2482B2] text-white border-[#1B6B93] shadow-sm' : 'bg-white text-slate-700 border-[#D6E6F2] hover:bg-[#EAF3FA]' }}">
                    <span aria-hidden="true">{{ $catIcon }}</span>
                    <span>{{ $category->category_name }}</span>
                </button>
            @endforeach
        </div>

        {{-- Dynamic Error Banner for AJAX tile loading --}}
        <div id="tiles-error-banner" class="hidden bg-red-50 border-2 border-red-200 rounded-2xl p-5 text-center space-y-3">
            <p id="tiles-error-text" class="text-base font-bold text-red-700">Unable to load tiles. Please try again.</p>
            <button type="button" onclick="retryCurrentCategory()"
                    class="bg-red-600 hover:bg-red-700 text-white text-sm font-bold px-5 py-2 rounded-xl transition">
                Retry
            </button>
        </div>

        {{-- Large Touch-Friendly AAC Tile Grid --}}
        <div id="aac-tile-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @forelse($buttons as $button)
                @php
                    $isImageFile = str_contains($button->image_path, '/');
                    $imageUrl = $isImageFile ? asset('storage/' . $button->image_path) : '';
                @endphp
                <button type="button"
                        data-button-id="{{ $button->id }}"
                        data-label="{{ $button->button_label }}"
                        data-image="{{ $button->image_path }}"
                        data-is-image-file="{{ $isImageFile ? '1' : '0' }}"
                        data-image-url="{{ $imageUrl }}"
                        data-is-emergency="{{ $button->is_emergency ? '1' : '0' }}"
                        onclick="handleTileTap(this)"
                        class="aac-tile-btn group relative rounded-3xl p-5 flex flex-col items-center justify-center gap-3 min-h-[168px] sm:min-h-[185px] border-2 shadow-sm hover:shadow-md active:scale-95 transition cursor-pointer focus:outline-none focus:ring-4 {{ $button->is_emergency ? 'bg-red-50 border-red-400 hover:bg-red-100 focus:ring-red-300' : 'bg-white border-[#D6E6F2] hover:border-[#2482B2] hover:bg-[#F7FBFE] focus:ring-[#99CBE6]' }}">

                    {{-- Subtle Audio Indicator --}}
                    @if(!empty($button->audio_path))
                        <span title="Custom audio attached"
                              class="absolute top-3 right-3 text-xs font-bold px-2 py-0.5 rounded-full bg-[#E3F6EC] text-[#1D7A4D]">
                            &#128266;
                        </span>
                    @endif

                    {{-- Tile Icon (Uploaded JPG/PNG or Emoji) --}}
                    @if($isImageFile)
                        <img src="{{ $imageUrl }}"
                             alt="{{ $button->button_label }}"
                             class="w-20 h-20 sm:w-24 sm:h-24 object-cover rounded-2xl border border-slate-200 bg-slate-50">
                    @else
                        <span class="text-5xl sm:text-6xl leading-none" aria-hidden="true">{{ $button->image_path }}</span>
                    @endif

                    {{-- Tile Label --}}
                    <span class="text-lg sm:text-xl font-extrabold text-center leading-tight {{ $button->is_emergency ? 'text-red-700' : 'text-slate-900' }}">
                        {{ $button->button_label }}
                    </span>

                    {{-- Category Pill --}}
                    @if($button->category)
                        <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $button->is_emergency ? 'bg-red-200 text-red-800' : 'bg-[#EAF3FA] text-[#1B6B93]' }}">
                            {{ $button->category->category_name }}
                        </span>
                    @endif
                </button>
            @empty
                <div class="col-span-full bg-white border-2 border-[#D6E6F2] rounded-2xl p-10 text-center">
                    <p class="text-lg font-bold text-slate-700">No communication buttons in this category yet.</p>
                    <p class="text-sm text-slate-500 mt-1">Parents can add custom buttons from the Customize AAC page.</p>
                </div>
            @endforelse
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    const AAC_CONFIG = {
        childId: {{ (int) $activeChild->id }},
        childName: @json($activeChild->full_name),
        tilesUrl: @json(route('aac.child.tiles')),
        tapUrl: @json(route('aac.child.tap')),
        csrfToken: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
    };

    let currentCategory = @json((string) $selectedCategoryId);
    let currentAudio = null;
    let currentUtterance = null;
    let ttsEnabled = false;
    let playbackToken = 0;

    const volumeSlider = document.getElementById('aac-volume');
    const volumeLabel = document.getElementById('aac-volume-label');
    const ttsToggleBtn = document.getElementById('tts-toggle-btn');
    const tileGrid = document.getElementById('aac-tile-grid');
    const errorBanner = document.getElementById('tiles-error-banner');
    const errorText = document.getElementById('tiles-error-text');

    const feedbackBar = document.getElementById('feedback-bar');
    const feedbackIcon = document.getElementById('feedback-icon');
    const feedbackTitle = document.getElementById('feedback-title');
    const feedbackSubtitle = document.getElementById('feedback-subtitle');
    const feedbackBadge = document.getElementById('feedback-badge');

    function getVolume() {
        return Math.min(1, Math.max(0, Number(volumeSlider?.value ?? 70) / 100));
    }

    function stopAllPlayback() {
        playbackToken += 1;
        currentUtterance = null;
        if (currentAudio) {
            currentAudio.pause();
            currentAudio.currentTime = 0;
            currentAudio = null;
        }
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }
        return playbackToken;
    }

    if (volumeSlider) {
        volumeSlider.addEventListener('input', () => {
            volumeLabel.textContent = `${volumeSlider.value}%`;
            if (currentAudio) {
                currentAudio.volume = getVolume();
            }
        });
    }

    if (ttsToggleBtn) {
        ttsToggleBtn.addEventListener('click', () => {
            ttsEnabled = !ttsEnabled;
            ttsToggleBtn.textContent = ttsEnabled ? 'Voice Assist: ON' : 'Voice Assist: OFF';
            ttsToggleBtn.className = ttsEnabled
                ? 'text-xs font-semibold px-3 py-2 rounded-xl border border-[#2482B2] bg-[#EAF3FA] text-[#1B6B93] transition'
                : 'text-xs font-semibold px-3 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 transition';
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function setFeedback({ label, isImageFile, imageUrl, imagePath, subtitle, badgeText, variant }) {
        if (isImageFile && imageUrl) {
            feedbackIcon.innerHTML = `<img src="${escapeHtml(imageUrl)}" alt="${escapeHtml(label)}" class="w-full h-full object-cover">`;
        } else {
            feedbackIcon.textContent = imagePath || '💬';
        }

        feedbackTitle.textContent = label;
        feedbackSubtitle.textContent = subtitle;

        feedbackBadge.classList.remove('hidden', 'bg-[#EAF3FA]', 'text-[#1B6B93]', 'bg-amber-100', 'text-amber-800', 'bg-red-100', 'text-red-700', 'bg-[#E3F6EC]', 'text-[#1D7A4D]');
        feedbackBar.classList.remove('border-[#D6E6F2]', 'border-[#2482B2]', 'border-red-500', 'bg-white', 'bg-red-50');

        if (variant === 'emergency') {
            feedbackBar.classList.add('border-red-500', 'bg-red-50');
            feedbackBadge.classList.add('bg-red-100', 'text-red-700');
        } else if (variant === 'no-audio') {
            feedbackBar.classList.add('border-[#2482B2]', 'bg-white');
            feedbackBadge.classList.add('bg-amber-100', 'text-amber-800');
        } else if (variant === 'playing') {
            feedbackBar.classList.add('border-[#2482B2]', 'bg-white');
            feedbackBadge.classList.add('bg-[#E3F6EC]', 'text-[#1D7A4D]');
        } else {
            feedbackBar.classList.add('border-[#D6E6F2]', 'bg-white');
            feedbackBadge.classList.add('bg-[#EAF3FA]', 'text-[#1B6B93]');
        }

        if (badgeText) {
            feedbackBadge.textContent = badgeText;
        } else {
            feedbackBadge.classList.add('hidden');
        }
    }

    // Play uploaded audio file at controlled volume
    function playAudioFile(url, token, onFail) {
        if (token !== playbackToken) return;
        try {
            if (currentAudio) {
                currentAudio.pause();
                currentAudio.currentTime = 0;
            }
            currentAudio = new Audio(url);
            currentAudio.volume = getVolume();
            currentAudio.play().catch(() => {
                if (token === playbackToken && typeof onFail === 'function') {
                    onFail();
                }
            });
        } catch (err) {
            if (token === playbackToken && typeof onFail === 'function') {
                onFail();
            }
        }
    }

    // Speak text via Voice Assist, then run optional onDone callback
    function speakText(text, token, onDone) {
        if (!ttsEnabled || !('speechSynthesis' in window)) return false;
        try {
            let finished = false;
            const complete = () => {
                if (finished || token !== playbackToken) return;
                finished = true;
                currentUtterance = null;
                if (typeof onDone === 'function') onDone();
            };

            const utterance = new SpeechSynthesisUtterance(text);
            utterance.volume = getVolume();
            utterance.rate = 0.92;
            utterance.onend = complete;
            utterance.onerror = complete;

            // Keep active reference so Chrome/Edge does not garbage-collect utterance before onend fires
            currentUtterance = utterance;
            window.speechSynthesis.speak(utterance);
            return true;
        } catch (err) {
            return false;
        }
    }

    // Handle tile tap (UC011 & UC009)
    async function handleTileTap(el) {
        const buttonId = Number(el.dataset.buttonId);
        const label = el.dataset.label || '';
        const imagePath = el.dataset.image || '';
        const isImageFile = el.dataset.isImageFile === '1';
        const imageUrl = el.dataset.imageUrl || '';
        const isEmergency = el.dataset.isEmergency === '1';

        const token = stopAllPlayback();

        el.classList.add('ring-4', isEmergency ? 'ring-red-400' : 'ring-[#2482B2]');
        setTimeout(() => {
            el.classList.remove('ring-4', isEmergency ? 'ring-red-400' : 'ring-[#2482B2]');
        }, 450);

        setFeedback({
            label,
            isImageFile,
            imageUrl,
            imagePath,
            subtitle: isEmergency ? 'Sending emergency alert to parent...' : 'Selected',
            badgeText: isEmergency ? 'Sending SOS' : 'Tapped',
            variant: isEmergency ? 'emergency' : 'default',
        });

        try {
            const response = await fetch(AAC_CONFIG.tapUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': AAC_CONFIG.csrfToken,
                },
                body: JSON.stringify({
                    child_id: AAC_CONFIG.childId,
                    button_id: buttonId,
                }),
            });

            const data = await response.json();

            if (token !== playbackToken) return;

            if (!response.ok || !data.success) {
                setFeedback({
                    label,
                    isImageFile,
                    imageUrl,
                    imagePath,
                    subtitle: data.message || 'Unable to process tap. Please try again.',
                    badgeText: 'Error',
                    variant: 'emergency',
                });
                return;
            }

            if (data.is_emergency && data.emergency_sent) {
                setFeedback({
                    label: data.label,
                    isImageFile,
                    imageUrl,
                    imagePath,
                    subtitle: data.message,
                    badgeText: 'SOS Sent',
                    variant: 'emergency',
                });

                if (ttsEnabled && data.has_audio && data.audio_url) {
                    const spoke = speakText('Emergency alert sent', token, () => {
                        playAudioFile(data.audio_url, token);
                    });
                    if (!spoke) playAudioFile(data.audio_url, token);
                } else if (data.has_audio && data.audio_url) {
                    playAudioFile(data.audio_url, token);
                } else {
                    speakText('Emergency alert sent', token);
                }
                return;
            }

            if (data.has_audio && data.audio_url) {
                const startAudio = () => {
                    if (token !== playbackToken) return;
                    setFeedback({
                        label: data.label,
                        isImageFile,
                        imageUrl,
                        imagePath,
                        subtitle: `Playing audio for "${data.label}"`,
                        badgeText: 'Playing Audio',
                        variant: 'playing',
                    });

                    playAudioFile(data.audio_url, token, () => {
                        setFeedback({
                            label: data.label,
                            isImageFile,
                            imageUrl,
                            imagePath,
                            subtitle: `${data.label} — Audio not available`,
                            badgeText: 'Audio not available',
                            variant: 'no-audio',
                        });
                    });
                };

                if (ttsEnabled && speakText(data.label, token, startAudio)) {
                    setFeedback({
                        label: data.label,
                        isImageFile,
                        imageUrl,
                        imagePath,
                        subtitle: `Speaking "${data.label}", then playing audio...`,
                        badgeText: 'Voice + Audio',
                        variant: 'playing',
                    });
                } else {
                    startAudio();
                }
            } else if (speakText(data.label, token)) {
                setFeedback({
                    label: data.label,
                    isImageFile,
                    imageUrl,
                    imagePath,
                    subtitle: `Speaking "${data.label}" via Voice Assist`,
                    badgeText: 'Voice Assist',
                    variant: 'playing',
                });
            } else {
                // US011 Alternative Flow 2: Display label and "Audio not available"
                setFeedback({
                    label: data.label,
                    isImageFile,
                    imageUrl,
                    imagePath,
                    subtitle: 'Audio not available',
                    badgeText: 'Audio not available',
                    variant: 'no-audio',
                });
            }
        } catch (err) {
            if (token !== playbackToken) return;
            setFeedback({
                label,
                isImageFile,
                imageUrl,
                imagePath,
                subtitle: isEmergency
                    ? 'Failed to send emergency alert. Please try again.'
                    : 'Connection error. Please try again.',
                badgeText: 'Failed',
                variant: 'emergency',
            });
        }
    }

    // Category filter via AacBoardController@getTiles
    async function selectCategory(category, tabBtn) {
        currentCategory = String(category);

        document.querySelectorAll('.category-tab').forEach((btn) => {
            btn.classList.remove('bg-[#2482B2]', 'text-white', 'border-[#1B6B93]', 'shadow-sm');
            btn.classList.add('bg-white', 'text-slate-700', 'border-[#D6E6F2]');
        });

        if (tabBtn) {
            tabBtn.classList.remove('bg-white', 'text-slate-700', 'border-[#D6E6F2]');
            tabBtn.classList.add('bg-[#2482B2]', 'text-white', 'border-[#1B6B93]', 'shadow-sm');
        }

        if (errorBanner) errorBanner.classList.add('hidden');

        try {
            const url = `${AAC_CONFIG.tilesUrl}?child_id=${encodeURIComponent(AAC_CONFIG.childId)}&category=${encodeURIComponent(currentCategory)}`;
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' },
            });
            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Unable to load tiles. Please try again.');
            }

            renderTiles(data.tiles || []);
        } catch (err) {
            if (errorText) errorText.textContent = err.message || 'Unable to load tiles. Please try again.';
            if (errorBanner) errorBanner.classList.remove('hidden');
            if (tileGrid) tileGrid.innerHTML = '';
        }
    }

    function retryCurrentCategory() {
        const activeBtn = document.querySelector(`.category-tab[data-category="${CSS.escape(currentCategory)}"]`);
        selectCategory(currentCategory, activeBtn);
    }

    function renderTiles(tiles) {
        if (!tileGrid) return;

        if (!tiles.length) {
            tileGrid.innerHTML = `
                <div class="col-span-full bg-white border-2 border-[#D6E6F2] rounded-2xl p-10 text-center">
                    <p class="text-lg font-bold text-slate-700">No communication buttons in this category yet.</p>
                    <p class="text-sm text-slate-500 mt-1">Parents can add custom buttons from the Customize AAC page.</p>
                </div>
            `;
            return;
        }

        tileGrid.innerHTML = tiles.map((tile) => {
            const isEmergency = Boolean(tile.is_emergency);
            const isImageFile = Boolean(tile.is_image_file && tile.image_url);
            const cardClasses = isEmergency
                ? 'bg-red-50 border-red-400 hover:bg-red-100 focus:ring-red-300'
                : 'bg-white border-[#D6E6F2] hover:border-[#2482B2] hover:bg-[#F7FBFE] focus:ring-[#99CBE6]';
            const labelClass = isEmergency ? 'text-red-700' : 'text-slate-900';
            const badgeClass = isEmergency ? 'bg-red-200 text-red-800' : 'bg-[#EAF3FA] text-[#1B6B93]';

            const iconHtml = isImageFile
                ? `<img src="${escapeHtml(tile.image_url)}" alt="${escapeHtml(tile.label)}" class="w-20 h-20 sm:w-24 sm:h-24 object-cover rounded-2xl border border-slate-200 bg-slate-50">`
                : `<span class="text-5xl sm:text-6xl leading-none" aria-hidden="true">${escapeHtml(tile.image_path)}</span>`;

            const audioBadge = tile.has_audio
                ? `<span title="Custom audio attached" class="absolute top-3 right-3 text-xs font-bold px-2 py-0.5 rounded-full bg-[#E3F6EC] text-[#1D7A4D]">&#128266;</span>`
                : '';

            const categoryPill = tile.category_name
                ? `<span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full ${badgeClass}">${escapeHtml(tile.category_name)}</span>`
                : '';

            return `
                <button type="button"
                        data-button-id="${Number(tile.id)}"
                        data-label="${escapeHtml(tile.label)}"
                        data-image="${escapeHtml(tile.image_path)}"
                        data-is-image-file="${isImageFile ? '1' : '0'}"
                        data-image-url="${escapeHtml(tile.image_url || '')}"
                        data-is-emergency="${isEmergency ? '1' : '0'}"
                        onclick="handleTileTap(this)"
                        class="aac-tile-btn group relative rounded-3xl p-5 flex flex-col items-center justify-center gap-3 min-h-[168px] sm:min-h-[185px] border-2 shadow-sm hover:shadow-md active:scale-95 transition cursor-pointer focus:outline-none focus:ring-4 ${cardClasses}">
                    ${audioBadge}
                    ${iconHtml}
                    <span class="text-lg sm:text-xl font-extrabold text-center leading-tight ${labelClass}">
                        ${escapeHtml(tile.label)}
                    </span>
                    ${categoryPill}
                </button>
            `;
        }).join('');
    }
</script>
@endpush