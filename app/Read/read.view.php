<!doctype html>
<html lang="en" class="h-dvh bg-white">
<head>
    <title>Speed reader | stitcher.io</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover"/>
    <meta name="theme-color" content="#ffffff">
    <link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon/favicon-16x16.png">
    <x-vite-tags entrypoint="app/main.entrypoint.css"/>
</head>
<body class="h-full antialiased text-gray-900 selection:bg-primary/20">
    {{-- The paste screen mirrors the reading screen: a plain white page, the title in the top-left where the "⋯" button sits on the right while reading, and a thin line along the bottom where the progress bar goes. --}}
    <div class="h-full flex flex-col">
        <header class="flex items-center justify-between gap-4 px-4 pt-4" style="padding-top: max(16px, env(safe-area-inset-top))">
            <h1 class="h-10 flex items-center font-mono text-lg text-gray-900">sp<span class="text-primary font-bold">e</span>ed reader</h1>
            <button
                id="read-clear"
                type="button"
                class="h-10 px-3 rounded-lg text-sm font-semibold text-gray-400 hover:text-gray-900 hover:bg-gray-100 transition-colors cursor-pointer invisible"
            >Clear</button>
        </header>

        <main class="flex-1 min-h-0 flex px-4 py-6">
            <textarea
                id="read-text"
                placeholder="Paste your text here…"
                class="flex-1 max-w-2xl mx-auto bg-transparent text-lg leading-relaxed placeholder:text-gray-300 caret-primary outline-none resize-none"
                autofocus
            ></textarea>
        </main>

        <footer style="padding-bottom: max(16px, env(safe-area-inset-bottom))">
            <div class="h-1 bg-gray-100"></div>
            <div class="max-w-2xl mx-auto px-4 pt-4 flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
                <span id="read-stats" class="font-mono text-sm text-gray-500"></span>
                <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
                    <x-read-pace />
                    <button
                        id="read-start"
                        type="button"
                        class="bg-gray-900 text-white font-semibold px-4 py-2 rounded-lg cursor-pointer disabled:opacity-30 disabled:cursor-not-allowed"
                        disabled
                    >Start reading</button>
                </div>
            </div>
            <p class="hidden sm:block max-w-2xl mx-auto px-4 pt-3 text-xs text-gray-400">
                While reading: space to pause, ← → to step, ↑ ↓ to change pace, esc to stop.
            </p>
        </footer>
    </div>

    <div id="read-mode" class="hidden fixed inset-0 z-50 bg-white flex-col">
        {{-- Controls are collapsed into a "⋯" button so they don't distract from the word. They expand on hover, on keyboard focus, or when the button is tapped (for touch screens). --}}
        <div
            id="read-controls"
            class="group/controls absolute top-0 right-0 z-20 p-4 flex flex-col items-end"
            style="padding-top: max(16px, env(safe-area-inset-top))"
        >
            <button
                id="read-controls-toggle"
                type="button"
                aria-label="Controls"
                aria-haspopup="true"
                class="w-10 h-10 rounded-full flex items-center justify-center gap-1 text-gray-400 hover:text-gray-900 hover:bg-gray-100 group-hover/controls:bg-gray-100 group-hover/controls:text-gray-900 group-data-open/controls:bg-gray-100 group-data-open/controls:text-gray-900 transition-colors cursor-pointer"
            >
                <span class="w-1 h-1 rounded-full bg-current"></span>
                <span class="w-1 h-1 rounded-full bg-current"></span>
                <span class="w-1 h-1 rounded-full bg-current"></span>
            </button>

            {{-- pt-2 instead of a margin, so there's no gap between button and panel where hover would be lost. --}}
            <div class="pt-2 invisible opacity-0 -translate-y-1 scale-95 origin-top-right transition duration-150 group-hover/controls:visible group-hover/controls:opacity-100 group-hover/controls:translate-y-0 group-hover/controls:scale-100 group-data-open/controls:visible group-data-open/controls:opacity-100 group-data-open/controls:translate-y-0 group-data-open/controls:scale-100 group-has-[:focus-visible]/controls:visible group-has-[:focus-visible]/controls:opacity-100 group-has-[:focus-visible]/controls:translate-y-0 group-has-[:focus-visible]/controls:scale-100">
                <div class="w-[22rem] max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-lg ring-1 ring-gray-100 p-4 grid gap-4">
                    <x-read-pace />
                    <div class="flex items-center justify-between gap-2 text-sm">
                        <span id="read-position" class="font-mono text-gray-500"></span>
                        <div class="flex gap-2">
                            <button id="read-toggle" type="button" class="bg-gray-100 hover:bg-gray-200 font-semibold px-3 py-2 rounded-lg cursor-pointer">Pause</button>
                            <button id="read-restart" type="button" class="bg-gray-100 hover:bg-gray-200 font-semibold px-3 py-2 rounded-lg cursor-pointer">Restart</button>
                            <button id="read-stop" type="button" class="bg-gray-900 text-white font-semibold px-3 py-2 rounded-lg cursor-pointer">Stop</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- The stage covers the whole screen so the word sits in its exact centre; guides and the paused hint are positioned around the word without taking up layout space. --}}
        <div id="read-stage" class="absolute inset-0 flex items-center justify-center select-none cursor-pointer px-4">
            <div class="relative">
                <div class="absolute bottom-full left-1/2 w-px h-4 bg-gray-300"></div>
                <div id="read-word" class="font-mono text-4xl sm:text-6xl leading-none py-6 whitespace-pre transition duration-200 data-paused:opacity-40 data-paused:blur-[2px]"></div>
                <div class="absolute top-full left-1/2 w-px h-4 bg-gray-300"></div>
                <div id="read-paused" class="absolute top-full mt-10 left-1/2 -translate-x-1/2 whitespace-nowrap text-sm text-gray-400 invisible">Paused — tap or press space to continue</div>
            </div>
        </div>

        <div
            id="read-scrubber"
            class="group relative z-10 mt-auto pt-4 cursor-pointer touch-none select-none"
            style="padding-bottom: max(16px, env(safe-area-inset-bottom))"
        >
            <div class="relative h-1 group-hover:h-2 group-data-scrubbing:h-2 bg-gray-100 transition-[height]">
                <div id="read-progress" class="h-full bg-primary" style="width: 0"></div>
                <div id="read-handle" class="absolute top-1/2 -translate-x-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-primary shadow scale-0 group-hover:scale-100 group-data-scrubbing:scale-100 transition-transform" style="left: 0"></div>
            </div>
        </div>
    </div>

        <script>
            (() => {
                const STORAGE_TEXT = 'read.text';
                const STORAGE_WPM = 'read.wpm';
                const STORAGE_POSITION = 'read.position';
                const STORAGE_OPEN = 'read.open';

                const textarea = document.getElementById('read-text');
                const startButton = document.getElementById('read-start');
                const clearButton = document.getElementById('read-clear');
                const stats = document.getElementById('read-stats');
                const MIN_WPM = 50;
                const MAX_WPM = 1500;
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

                const countWords = () => textarea.value.split(/\s+/).filter(Boolean).length;

                const updatePasteScreen = () => {
                    const count = countWords();
                    const minutes = Math.round(count / wpm);

                    stats.textContent = count === 0
                        ? ''
                        : count.toLocaleString() + (count === 1 ? ' word' : ' words') + ' · ' + (minutes === 0 ? 'under a minute' : '~' + minutes + ' min');
                    startButton.disabled = count === 0;
                    clearButton.classList.toggle('invisible', textarea.value === '');
                };

                const setWpm = (value) => {
                    wpm = Math.max(MIN_WPM, Math.min(MAX_WPM, Number(value) || 300));
                    wpmLabels.forEach((label) => label.textContent = wpm);
                    localStorage.setItem(STORAGE_WPM, wpm);
                    updatePasteScreen();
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
                    localStorage.setItem(STORAGE_POSITION, index);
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
                    delete wordElement.dataset.paused;
                    render();
                    schedule();
                };

                const pause = () => {
                    playing = false;
                    clearTimeout(timer);
                    if (index >= words.length - 1) {
                        toggleButton.textContent = 'Replay';
                        pausedElement.textContent = 'Finished — press space to read again';
                    } else if (index === 0) {
                        toggleButton.textContent = 'Start';
                        pausedElement.textContent = 'Press space to start';
                    } else {
                        toggleButton.textContent = 'Resume';
                        pausedElement.textContent = 'Paused — tap or press space to continue';
                    }

                    pausedElement.classList.remove('invisible');
                    wordElement.dataset.paused = '';
                };

                const toggle = () => playing ? pause() : play();

                const step = (amount) => {
                    pause();
                    index = Math.max(0, Math.min(words.length - 1, index + amount));
                    render();
                };

                // Opens paused: reading only starts once the reader presses space (or taps the word).
                const open = (startAt = 0) => {
                    words = textarea.value.split(/\s+/).filter(Boolean);

                    if (!words.length) return;

                    index = Math.max(0, Math.min(words.length - 1, Number(startAt) || 0));
                    mode.classList.remove('hidden');
                    mode.classList.add('flex');
                    document.documentElement.classList.add('overflow-hidden');
                    localStorage.setItem(STORAGE_OPEN, '1');

                    // Don't leave focus on the start button (or textarea) behind the overlay, it would swallow key presses.
                    document.activeElement?.blur();

                    render();
                    pause();
                };

                const close = () => {
                    pause();
                    mode.classList.add('hidden');
                    mode.classList.remove('flex');
                    document.documentElement.classList.remove('overflow-hidden');
                    localStorage.removeItem(STORAGE_OPEN);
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
                    // Show the word sharply while scrubbing, even when paused, so you can see where you are.
                    delete wordElement.dataset.paused;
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

                textarea.addEventListener('input', () => {
                    localStorage.removeItem(STORAGE_POSITION);
                    localStorage.setItem(STORAGE_TEXT, textarea.value);
                    updatePasteScreen();
                });

                clearButton.addEventListener('click', () => {
                    textarea.value = '';
                    textarea.dispatchEvent(new Event('input'));
                    textarea.focus();
                });

                textarea.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' && (event.metaKey || event.ctrlKey)) open();
                });

                const changeWpm = (amount) => {
                    setWpm(wpm + amount);
                    schedule();
                };

                // Pace buttons: one step per press, and holding one keeps stepping, faster the longer it's held.
                document.querySelectorAll('[data-pace-step]').forEach((button) => {
                    const amount = Number(button.dataset.paceStep);
                    let repeat = null;

                    const stop = () => clearTimeout(repeat);

                    button.addEventListener('pointerdown', (event) => {
                        event.preventDefault();
                        changeWpm(amount);

                        let delay = 400;
                        const tick = () => {
                            changeWpm(amount);
                            delay = Math.max(60, delay * 0.8);
                            repeat = setTimeout(tick, delay);
                        };

                        repeat = setTimeout(tick, delay);
                    });

                    ['pointerup', 'pointerleave', 'pointercancel'].forEach((name) => button.addEventListener(name, stop));

                    // Keyboard activation (enter/space on a focused button) doesn't fire pointer events.
                    button.addEventListener('click', (event) => {
                        if (event.detail === 0) changeWpm(amount);
                    });
                });

                startButton.addEventListener('click', () => open());
                let closedControls = false;

                stage.addEventListener('click', () => {
                    // A tap that only closed the controls shouldn't also start or pause reading.
                    if (closedControls) {
                        closedControls = false;
                        return;
                    }

                    toggle();
                });

                // Touch screens have no hover: tapping "⋯" opens the controls, tapping anywhere else closes them again.
                const controls = document.getElementById('read-controls');

                document.getElementById('read-controls-toggle').addEventListener('click', () => {
                    controls.toggleAttribute('data-open');
                });

                document.addEventListener('pointerdown', (event) => {
                    if (controls.contains(event.target) || !controls.hasAttribute('data-open')) return;

                    controls.removeAttribute('data-open');
                    closedControls = stage.contains(event.target);
                });
                toggleButton.addEventListener('click', toggle);
                document.getElementById('read-restart').addEventListener('click', () => {
                    index = 0;
                    play();
                });
                document.getElementById('read-stop').addEventListener('click', close);

                document.addEventListener('keydown', (event) => {
                    if (!isOpen()) return;

                    // Handled regardless of focus: preventDefault also stops a focused button from being "clicked" by space.
                    if (event.key === ' ') {
                        event.preventDefault();
                        toggle();
                    } else if (event.key === 'Escape') {
                        close();
                    } else if (event.key === 'ArrowLeft') {
                        step(-1);
                    } else if (event.key === 'ArrowRight') {
                        step(1);
                    } else if (event.key === 'ArrowUp') {
                        event.preventDefault();
                        changeWpm(25);
                    } else if (event.key === 'ArrowDown') {
                        event.preventDefault();
                        changeWpm(-25);
                    }
                });

                if (localStorage.getItem(STORAGE_OPEN)) {
                    open(localStorage.getItem(STORAGE_POSITION));
                }
            })();
        </script>
</body>
</html>
