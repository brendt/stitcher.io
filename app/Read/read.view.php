<x-base title="Speed reader" :footer="false">
    <div class="max-w-3xl mx-auto grid gap-4 p-2">
        <h1 class="text-2xl font-bold">Speed reader</h1>

        <textarea
            id="read-text"
            rows="14"
            placeholder="Paste your text here…"
            class="w-full bg-white rounded-xl shadow-sm p-4 text-base leading-relaxed outline-none focus:ring-2 focus:ring-primary resize-y"
        ></textarea>

        <div class="bg-white rounded-xl shadow-sm p-4 grid gap-2">
            <label for="read-wpm" class="flex justify-between text-sm text-gray-600">
                <span>Pace</span>
                <span><span class="read-wpm-value font-mono font-semibold text-gray-900">300</span> words per minute</span>
            </label>
            <input id="read-wpm" type="range" min="100" max="1000" step="25" value="300" class="w-full accent-primary">
        </div>

        <button
            id="read-start"
            type="button"
            class="bg-primary text-white font-bold py-3 rounded-xl shadow-sm disabled:opacity-50 cursor-pointer disabled:cursor-not-allowed"
            disabled
        >Start reading</button>

        <p class="text-sm text-gray-500 text-center">
            While reading: <kbd>space</kbd> to pause, <kbd>←</kbd> <kbd>→</kbd> to step, <kbd>esc</kbd> to stop.
        </p>
    </div>

    <div id="read-mode" class="hidden fixed inset-0 z-50 bg-white flex-col">
        <div id="read-scrubber" class="group relative py-2 -mb-2 z-10 cursor-pointer touch-none select-none">
            <div class="relative h-1 group-hover:h-2 group-data-scrubbing:h-2 bg-gray-100 transition-[height]">
                <div id="read-progress" class="h-full bg-primary" style="width: 0"></div>
                <div id="read-handle" class="absolute top-1/2 -translate-x-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-primary shadow scale-0 group-hover:scale-100 group-data-scrubbing:scale-100 transition-transform" style="left: 0"></div>
            </div>
        </div>

        <div id="read-stage" class="flex-1 flex flex-col items-center justify-center select-none cursor-pointer px-4">
            <div class="w-px h-4 bg-gray-300"></div>
            <div id="read-word" class="font-mono text-4xl sm:text-6xl py-6 whitespace-pre"></div>
            <div class="w-px h-4 bg-gray-300"></div>
            <div id="read-paused" class="mt-6 text-sm text-gray-400 invisible">Paused — tap or press space to continue</div>
        </div>

        <div class="p-4 grid gap-3 max-w-xl w-full mx-auto" style="padding-bottom: max(16px, env(safe-area-inset-bottom))">
            <div class="grid gap-1">
                <label for="read-wpm-live" class="flex justify-between text-sm text-gray-600">
                    <span>Pace</span>
                    <span><span class="read-wpm-value font-mono font-semibold text-gray-900">300</span> wpm</span>
                </label>
                <input id="read-wpm-live" type="range" min="100" max="1000" step="25" value="300" class="w-full accent-primary">
            </div>
            <div class="flex items-center justify-between gap-2 text-sm">
                <span id="read-position" class="font-mono text-gray-500"></span>
                <div class="flex gap-2">
                    <button id="read-toggle" type="button" class="bg-gray-100 hover:bg-gray-200 font-semibold px-4 py-2 rounded-lg cursor-pointer">Pause</button>
                    <button id="read-restart" type="button" class="bg-gray-100 hover:bg-gray-200 font-semibold px-4 py-2 rounded-lg cursor-pointer">Restart</button>
                    <button id="read-stop" type="button" class="bg-gray-900 text-white font-semibold px-4 py-2 rounded-lg cursor-pointer">Stop</button>
                </div>
            </div>
        </div>
    </div>

    <x-slot name="scripts">
        <script>
            (() => {
                const STORAGE_TEXT = 'read.text';
                const STORAGE_WPM = 'read.wpm';

                const textarea = document.getElementById('read-text');
                const startButton = document.getElementById('read-start');
                const sliders = [document.getElementById('read-wpm'), document.getElementById('read-wpm-live')];
                const wpmLabels = document.querySelectorAll('.read-wpm-value');
                const mode = document.getElementById('read-mode');
                const stage = document.getElementById('read-stage');
                const wordElement = document.getElementById('read-word');
                const pausedElement = document.getElementById('read-paused');
                const progress = document.getElementById('read-progress');
                const handle = document.getElementById('read-handle');
                const scrubber = document.getElementById('read-scrubber');
                const position = document.getElementById('read-position');
                const toggleButton = document.getElementById('read-toggle');
                const focusElement = document.createElement('span');
                focusElement.className = 'text-primary font-bold';

                let words = [];
                let index = 0;
                let wpm = 300;
                let timer = null;
                let playing = false;

                const setWpm = (value) => {
                    wpm = Number(value);
                    sliders.forEach((slider) => slider.value = wpm);
                    wpmLabels.forEach((label) => label.textContent = wpm);
                    localStorage.setItem(STORAGE_WPM, wpm);
                };

                // The letter the eye should focus on, roughly a third into the word.
                const focusIndex = (word) => {
                    const length = word.replace(/[^\p{L}\p{N}]/gu, '').length;

                    if (length <= 1) return 0;
                    if (length <= 5) return 1;
                    if (length <= 9) return 2;
                    if (length <= 13) return 3;

                    return 4;
                };

                const render = () => {
                    const word = words[index] ?? '';
                    const leading = word.match(/^[^\p{L}\p{N}]*/u)[0].length;
                    const focus = Math.min(word.length - 1, leading + focusIndex(word));
                    const before = word.slice(0, focus);
                    const after = word.slice(focus + 1);

                    // Pad both sides equally so the focus letter stays centred under the guides.
                    const width = Math.max(before.length, after.length);

                    focusElement.textContent = word[focus] ?? '';
                    wordElement.replaceChildren(
                        before.padStart(width, ' '),
                        focusElement,
                        after.padEnd(width, ' '),
                    );

                    const percentage = words.length ? ((index + 1) / words.length * 100) + '%' : '0';
                    progress.style.width = percentage;
                    handle.style.left = percentage;
                    position.textContent = (index + 1) + ' / ' + words.length;
                };

                const delayFor = (word) => {
                    let delay = 60000 / wpm;

                    if (/[.!?…]["')\]]*$/.test(word)) delay *= 2.2;
                    else if (/[,;:—–-]["')\]]*$/.test(word)) delay *= 1.5;

                    if (word.length > 8) delay *= 1.2;

                    return delay;
                };

                const schedule = () => {
                    clearTimeout(timer);

                    if (!playing) return;

                    timer = setTimeout(() => {
                        if (index >= words.length - 1) {
                            pause();
                            return;
                        }

                        index++;
                        render();
                        schedule();
                    }, delayFor(words[index]));
                };

                const play = () => {
                    if (index >= words.length - 1) index = 0;

                    playing = true;
                    toggleButton.textContent = 'Pause';
                    pausedElement.classList.add('invisible');
                    render();
                    schedule();
                };

                const pause = () => {
                    playing = false;
                    clearTimeout(timer);
                    toggleButton.textContent = index >= words.length - 1 ? 'Replay' : 'Resume';
                    pausedElement.classList.remove('invisible');
                };

                const toggle = () => playing ? pause() : play();

                const step = (amount) => {
                    pause();
                    index = Math.max(0, Math.min(words.length - 1, index + amount));
                    render();
                };

                const open = () => {
                    words = textarea.value.split(/\s+/).filter(Boolean);

                    if (!words.length) return;

                    index = 0;
                    mode.classList.remove('hidden');
                    mode.classList.add('flex');
                    document.documentElement.classList.add('overflow-hidden');
                    play();
                };

                const close = () => {
                    pause();
                    mode.classList.add('hidden');
                    mode.classList.remove('flex');
                    document.documentElement.classList.remove('overflow-hidden');
                    textarea.focus();
                };

                const isOpen = () => !mode.classList.contains('hidden');

                // Scrubbing: drag along the progress bar to jump through the text, like a video timeline.
                let wasPlaying = false;

                const scrubTo = (event) => {
                    const bounds = scrubber.getBoundingClientRect();
                    const ratio = Math.max(0, Math.min(1, (event.clientX - bounds.left) / bounds.width));

                    index = Math.max(0, Math.min(words.length - 1, Math.round(ratio * words.length) - 1));
                    render();
                };

                scrubber.addEventListener('pointerdown', (event) => {
                    if (!words.length) return;

                    event.preventDefault();
                    scrubber.setPointerCapture(event.pointerId);
                    scrubber.dataset.scrubbing = '';
                    wasPlaying = playing;
                    playing = false;
                    clearTimeout(timer);
                    scrubTo(event);
                });

                scrubber.addEventListener('pointermove', (event) => {
                    if (scrubber.hasPointerCapture(event.pointerId)) scrubTo(event);
                });

                const endScrub = (event) => {
                    if (!scrubber.hasPointerCapture(event.pointerId)) return;

                    scrubber.releasePointerCapture(event.pointerId);
                    delete scrubber.dataset.scrubbing;

                    if (wasPlaying && words.length - 1 > index) {
                        play();
                    } else {
                        pause();
                    }
                };

                scrubber.addEventListener('pointerup', endScrub);
                scrubber.addEventListener('pointercancel', endScrub);

                textarea.value = localStorage.getItem(STORAGE_TEXT) ?? '';
                setWpm(localStorage.getItem(STORAGE_WPM) ?? 300);
                startButton.disabled = !textarea.value.trim();

                textarea.addEventListener('input', () => {
                    localStorage.setItem(STORAGE_TEXT, textarea.value);
                    startButton.disabled = !textarea.value.trim();
                });

                textarea.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' && (event.metaKey || event.ctrlKey)) open();
                });

                sliders.forEach((slider) => slider.addEventListener('input', () => {
                    setWpm(slider.value);
                    schedule();
                }));

                startButton.addEventListener('click', open);
                stage.addEventListener('click', toggle);
                toggleButton.addEventListener('click', toggle);
                document.getElementById('read-restart').addEventListener('click', () => {
                    index = 0;
                    play();
                });
                document.getElementById('read-stop').addEventListener('click', close);

                document.addEventListener('keydown', (event) => {
                    if (!isOpen()) return;

                    if (event.key === ' ' && event.target.tagName !== 'BUTTON') {
                        event.preventDefault();
                        toggle();
                    } else if (event.key === 'Escape') {
                        close();
                    } else if (event.key === 'ArrowLeft' && event.target.type !== 'range') {
                        step(-1);
                    } else if (event.key === 'ArrowRight' && event.target.type !== 'range') {
                        step(1);
                    }
                });
            })();
        </script>
    </x-slot>
</x-base>
