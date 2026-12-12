<!doctype html>
<html lang="en" class="h-dvh bg-amber-50">
<head>
    <title>Maths | stitcher.io</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover"/>
    <meta name="theme-color" content="#fffbeb">
    <link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon/favicon-16x16.png">
    <x-vite-tags entrypoint="app/main.entrypoint.css"/>
    <style>
        /* A sticker is an emoji with a thick white outline and a soft shadow: the stacked drop-shadows draw the outline, the last one lifts it off the page. */
        .sticker {
            line-height: 1;
            user-select: none;
            filter:
                drop-shadow(3px 0 0 #fff) drop-shadow(-3px 0 0 #fff)
                drop-shadow(0 3px 0 #fff) drop-shadow(0 -3px 0 #fff)
                drop-shadow(2px 5px 4px rgb(0 0 0 / 0.35));
        }

        @keyframes maths-shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-12px); }
            40%, 80% { transform: translateX(12px); }
        }

        .maths-shake { animation: maths-shake 0.4s ease-in-out; }

        @keyframes maths-float {
            from { opacity: 1; transform: translate(-50%, 0) scale(1); }
            to { opacity: 0; transform: translate(-50%, -80px) scale(1.4); }
        }

        .maths-float { animation: maths-float 0.9s ease-out forwards; }

        .maths-paper {
            background-color: #fff;
            background-image: radial-gradient(rgb(0 0 0 / 0.08) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="h-full antialiased text-gray-900 select-none touch-manipulation">
    <div class="h-full flex flex-col">
        {{-- The header is always visible, so switching between sums and the sticker paper is possible at any time. --}}
        <header class="flex items-center justify-between gap-4 px-4 pt-4" style="padding-top: max(16px, env(safe-area-inset-top))">
            <nav class="flex gap-2 bg-white rounded-2xl p-1.5 shadow-sm">
                <button
                    type="button"
                    data-maths-tab="exercise"
                    class="px-4 py-2 rounded-xl font-bold text-lg cursor-pointer transition-colors text-gray-500 data-active:bg-gray-900 data-active:text-white"
                >✏️ Sums</button>
                <button
                    type="button"
                    data-maths-tab="paper"
                    class="px-4 py-2 rounded-xl font-bold text-lg cursor-pointer transition-colors text-gray-500 data-active:bg-gray-900 data-active:text-white"
                >🖼️ Stickers</button>
            </nav>
            <div class="flex items-center gap-2 bg-white rounded-2xl px-4 py-2 shadow-sm">
                <span class="text-2xl">🪙</span>
                <span id="maths-points" class="font-mono text-2xl font-bold tabular-nums">0</span>
            </div>
        </header>

        {{-- Exercise view: the tables to practise along the top, one sum in the middle, a number pad below. --}}
        <main id="maths-exercise" class="flex-1 min-h-0 flex flex-col items-center gap-6 px-4 py-6 overflow-y-auto">
            <div class="flex flex-wrap justify-center gap-2">
                <button
                    :foreach="range(2, 10) as $table"
                    type="button"
                    :data-maths-table="$table"
                    class="w-12 h-12 rounded-xl font-bold text-xl cursor-pointer transition-colors bg-white text-gray-400 shadow-sm data-active:bg-primary data-active:text-white"
                >{{ $table }}</button>
            </div>

            <div class="flex-1 flex flex-col items-center justify-center gap-6">
                <div id="maths-sum" class="relative flex items-center gap-4 font-mono text-6xl sm:text-7xl font-bold tabular-nums">
                    <span id="maths-question"></span>
                    <span class="text-gray-400">=</span>
                    <span
                        id="maths-answer"
                        class="min-w-[2.5ch] px-3 py-1 rounded-2xl bg-white shadow-inner text-center border-4 border-gray-200 transition-colors data-correct:border-green-400 data-correct:text-green-600"
                    >&nbsp;</span>
                    <span id="maths-reward" class="hidden absolute left-1/2 -top-8 text-4xl text-green-600 pointer-events-none">+1 🪙</span>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <button :foreach="[7, 8, 9, 4, 5, 6, 1, 2, 3] as $digit" type="button" :data-maths-key="$digit" class="w-20 h-20 rounded-2xl bg-white shadow-sm hover:bg-gray-50 active:bg-gray-200 font-bold text-3xl cursor-pointer">{{ $digit }}</button>
                    <button type="button" data-maths-key="back" aria-label="Erase" class="w-20 h-20 rounded-2xl bg-white shadow-sm hover:bg-gray-50 active:bg-gray-200 font-bold text-3xl cursor-pointer">⌫</button>
                    <button type="button" data-maths-key="0" class="w-20 h-20 rounded-2xl bg-white shadow-sm hover:bg-gray-50 active:bg-gray-200 font-bold text-3xl cursor-pointer">0</button>
                    <button type="button" data-maths-key="check" aria-label="Check" class="w-20 h-20 rounded-2xl bg-green-500 shadow-sm hover:bg-green-600 active:bg-green-700 text-white font-bold text-3xl cursor-pointer">✓</button>
                </div>
            </div>
        </main>

        {{-- Sticker paper: stickers to buy on the left, the paper on the right. Tap a sticker to pick it, then tap the paper to stick it. Stuck stickers can be dragged around. --}}
        <main id="maths-paper-view" class="hidden flex-1 min-h-0 gap-4 p-4" style="padding-bottom: max(16px, env(safe-area-inset-bottom))">
            <aside class="w-28 shrink-0 overflow-y-auto flex flex-col gap-3 pr-1">
                <button
                    :foreach="$stickers as $sticker"
                    type="button"
                    :data-maths-sticker="$sticker->emoji"
                    :data-price="$sticker->price"
                    class="flex flex-col items-center gap-1 py-3 rounded-2xl bg-white shadow-sm cursor-pointer transition border-4 border-transparent data-selected:border-primary data-[poor]:opacity-40 data-[poor]:cursor-not-allowed"
                >
                    <span class="sticker text-5xl">{{ $sticker->emoji }}</span>
                    <span class="font-mono text-sm font-bold text-gray-600">🪙 {{ $sticker->price }}</span>
                </button>
            </aside>

            <div class="flex-1 min-w-0 flex flex-col gap-2">
                <p id="maths-paper-hint" class="text-center text-gray-500 font-semibold h-6"></p>
                <div id="maths-paper" class="maths-paper relative flex-1 rounded-3xl shadow-md overflow-hidden touch-none"></div>
            </div>
        </main>
    </div>

    <script>
        (() => {
            const STORAGE = 'maths.state';
            const DEFAULT_STATE = { points: 0, tables: [2, 3, 4, 5, 10], stickers: [], view: 'exercise' };

            let state;

            try {
                state = { ...DEFAULT_STATE, ...JSON.parse(localStorage.getItem(STORAGE) ?? '{}') };
            } catch {
                state = { ...DEFAULT_STATE };
            }

            const save = () => localStorage.setItem(STORAGE, JSON.stringify(state));

            const pointsElement = document.getElementById('maths-points');
            const exerciseView = document.getElementById('maths-exercise');
            const paperView = document.getElementById('maths-paper-view');
            const tabButtons = document.querySelectorAll('[data-maths-tab]');
            const tableButtons = document.querySelectorAll('[data-maths-table]');
            const sumElement = document.getElementById('maths-sum');
            const questionElement = document.getElementById('maths-question');
            const answerElement = document.getElementById('maths-answer');
            const rewardElement = document.getElementById('maths-reward');
            const stickerButtons = document.querySelectorAll('[data-maths-sticker]');
            const paper = document.getElementById('maths-paper');
            const paperHint = document.getElementById('maths-paper-hint');

            const random = (min, max) => min + Math.floor(Math.random() * (max - min + 1));

            // Points

            const renderPoints = () => {
                pointsElement.textContent = state.points;

                stickerButtons.forEach((button) => {
                    button.toggleAttribute('data-poor', Number(button.dataset.price) > state.points);
                });
            };

            // Switching views

            const showView = (view) => {
                state.view = view;
                save();

                exerciseView.classList.toggle('hidden', view !== 'exercise');
                exerciseView.classList.toggle('flex', view === 'exercise');
                paperView.classList.toggle('hidden', view !== 'paper');
                paperView.classList.toggle('flex', view === 'paper');

                tabButtons.forEach((button) => {
                    button.toggleAttribute('data-active', button.dataset.mathsTab === view);
                });

                selectSticker(null);
            };

            tabButtons.forEach((button) => {
                button.addEventListener('click', () => showView(button.dataset.mathsTab));
            });

            // Exercises

            let question = null;
            let answer = '';
            let solving = false;

            const renderTables = () => {
                tableButtons.forEach((button) => {
                    button.toggleAttribute('data-active', state.tables.includes(Number(button.dataset.mathsTable)));
                });
            };

            const renderAnswer = () => {
                answerElement.innerHTML = answer === '' ? '&nbsp;' : answer;
            };

            const nextQuestion = () => {
                let next;

                // Avoid asking the same sum twice in a row, unless there's no other option.
                for (let attempt = 0; attempt < 20; attempt++) {
                    const table = state.tables[random(0, state.tables.length - 1)];
                    const other = random(1, 10);

                    if (Math.random() < 0.5) {
                        next = Math.random() < 0.5
                            ? { text: `${table} × ${other}`, result: table * other }
                            : { text: `${other} × ${table}`, result: table * other };
                    } else {
                        next = { text: `${table * other} ÷ ${table}`, result: other };
                    }

                    if (next.text !== question?.text) break;
                }

                question = next;
                answer = '';
                solving = false;
                answerElement.removeAttribute('data-correct');
                questionElement.textContent = question.text;
                renderAnswer();
            };

            const press = (key) => {
                if (solving) return;

                if (key === 'back') {
                    answer = answer.slice(0, -1);
                } else if (key === 'check') {
                    check();
                    return;
                } else if (answer.length < 3) {
                    answer = (answer + key).replace(/^0+(?=\d)/, '');
                }

                renderAnswer();
            };

            const check = () => {
                if (answer === '') return;

                if (Number(answer) === question.result) {
                    solving = true;
                    state.points += 1;
                    save();
                    renderPoints();

                    answerElement.setAttribute('data-correct', '');
                    rewardElement.classList.remove('hidden', 'maths-float');
                    void rewardElement.offsetWidth;
                    rewardElement.classList.add('maths-float');

                    setTimeout(nextQuestion, 900);

                    return;
                }

                sumElement.classList.remove('maths-shake');
                void sumElement.offsetWidth;
                sumElement.classList.add('maths-shake');
                answer = '';
                renderAnswer();
            };

            tableButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    const table = Number(button.dataset.mathsTable);

                    if (state.tables.includes(table)) {
                        // At least one table always stays selected.
                        if (state.tables.length === 1) return;

                        state.tables = state.tables.filter((t) => t !== table);
                    } else {
                        state.tables = [...state.tables, table].sort((a, b) => a - b);
                    }

                    save();
                    renderTables();
                    nextQuestion();
                });
            });

            document.querySelectorAll('[data-maths-key]').forEach((button) => {
                button.addEventListener('click', () => press(button.dataset.mathsKey));
            });

            document.addEventListener('keydown', (event) => {
                if (state.view !== 'exercise' || event.metaKey || event.ctrlKey || event.altKey) return;

                if (/^\d$/.test(event.key)) press(event.key);
                else if (event.key === 'Backspace') press('back');
                else if (event.key === 'Enter') press('check');
                else return;

                event.preventDefault();
            });

            // Sticker paper

            let selected = null;

            const selectSticker = (button) => {
                selected = button;

                stickerButtons.forEach((other) => other.toggleAttribute('data-selected', other === button));

                paper.classList.toggle('cursor-crosshair', button !== null);
                paperHint.textContent = button
                    ? 'Tap on the paper to stick it!'
                    : (state.stickers.length === 0 ? 'Pick a sticker on the left' : '');
            };

            const renderSticker = (sticker, index) => {
                const element = document.createElement('span');
                element.className = 'sticker absolute text-6xl sm:text-7xl cursor-grab';
                element.textContent = sticker.emoji;
                element.dataset.index = index;
                element.style.left = `${sticker.x}%`;
                element.style.top = `${sticker.y}%`;
                element.style.transform = `translate(-50%, -50%) rotate(${sticker.rotation}deg)`;
                paper.append(element);

                return element;
            };

            const renderPaper = () => {
                paper.replaceChildren();
                state.stickers.forEach(renderSticker);
            };

            const pointOnPaper = (event) => {
                const rect = paper.getBoundingClientRect();

                return {
                    x: Math.min(100, Math.max(0, (event.clientX - rect.left) / rect.width * 100)),
                    y: Math.min(100, Math.max(0, (event.clientY - rect.top) / rect.height * 100)),
                };
            };

            stickerButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    if (button.hasAttribute('data-poor')) {
                        paperHint.textContent = `You need ${button.dataset.price - state.points} more 🪙 for this one`;
                        return;
                    }

                    selectSticker(selected === button ? null : button);
                });
            });

            let dragging = null;

            paper.addEventListener('pointerdown', (event) => {
                // A picked sticker gets bought and stuck where the paper was tapped.
                if (selected) {
                    const price = Number(selected.dataset.price);

                    if (price > state.points) return;

                    const sticker = {
                        emoji: selected.dataset.mathsSticker,
                        ...pointOnPaper(event),
                        rotation: random(-15, 15),
                    };

                    state.points -= price;
                    state.stickers.push(sticker);
                    save();
                    renderPoints();
                    renderSticker(sticker, state.stickers.length - 1);
                    selectSticker(null);

                    return;
                }

                // Otherwise, a stuck sticker can be dragged to another spot.
                const element = event.target.closest('.sticker');

                if (!element) return;

                dragging = element;
                paper.append(element);
                element.classList.replace('cursor-grab', 'cursor-grabbing');
                paper.setPointerCapture(event.pointerId);
            });

            paper.addEventListener('pointermove', (event) => {
                if (!dragging) return;

                const { x, y } = pointOnPaper(event);
                dragging.style.left = `${x}%`;
                dragging.style.top = `${y}%`;
            });

            const endDrag = (event) => {
                if (!dragging) return;

                const sticker = state.stickers[Number(dragging.dataset.index)];
                Object.assign(sticker, pointOnPaper(event));

                // Keep the dragged sticker on top, also after reloading.
                state.stickers = [...state.stickers.filter((s) => s !== sticker), sticker];
                save();
                renderPaper();

                dragging = null;
            };

            paper.addEventListener('pointerup', endDrag);
            paper.addEventListener('pointercancel', endDrag);

            // Start

            renderPoints();
            renderTables();
            renderPaper();
            nextQuestion();
            showView(state.view);
        })();
    </script>
</body>
</html>
