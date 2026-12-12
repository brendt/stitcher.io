<!doctype html>
<html lang="nl" class="h-dvh bg-amber-50">
<head>
    <title>Rekenen | stitcher.io</title>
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
            --sticker-outline:
                drop-shadow(3px 0 0 #fff) drop-shadow(-3px 0 0 #fff)
                drop-shadow(0 3px 0 #fff) drop-shadow(0 -3px 0 #fff)
                drop-shadow(2px 5px 4px rgb(0 0 0 / 0.35));
            line-height: 1;
            user-select: none;
            filter: var(--sticker-outline);
        }

        /* Stickers he can't afford yet are shown in grayscale. */
        [data-poor] .sticker {
            filter: grayscale(1) var(--sticker-outline);
            opacity: 0.7;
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

        /* Room for the scrollbar next to the stickers: overlay scrollbars (macOS) ignore scrollbar-gutter, so padding keeps them apart. */
        .maths-sticker-list {
            padding: 0.25rem 1rem 0.25rem 0.25rem;
            scrollbar-gutter: stable;
            scrollbar-width: thin;
        }

        /* Special stickers stand out in the shop with their own card and a tag. */
        .maths-special-tag {
            position: absolute;
            top: -0.25rem;
            right: -0.25rem;
            padding: 0.125rem 0.5rem;
            border-radius: 9999px;
            border: 2px solid #fff;
            color: #fff;
            font-size: 0.8rem;
            font-weight: 900;
            letter-spacing: 0.05em;
            transform: rotate(8deg);
            box-shadow: 0 2px 4px rgb(0 0 0 / 0.25);
        }

        [data-poor] .maths-special-tag { filter: grayscale(1); }

        .maths-special-xl {
            background: linear-gradient(160deg, #fffbeb, #fde68a);
            box-shadow: 0 0 0 2px #f59e0b inset, 0 2px 6px rgb(245 158 11 / 0.35);
        }

        .maths-special-xl .maths-special-tag { background: linear-gradient(135deg, #f59e0b, #fe2977); }
        .maths-special-xl .sticker { font-size: 3.75rem; }

        /* On the paper, XL stickers are about twice the size of normal ones. */
        .maths-sticker-xl { font-size: clamp(7rem, 16vw, 11rem); }

        /* Glitter: a holographic card in the shop, and stickers whose colours shift while sparkles twinkle around them. */
        .maths-special-glitter {
            background: linear-gradient(120deg, #fce7f3, #e0e7ff, #ccfbf1, #fef9c3, #fce7f3);
            background-size: 300% 300%;
            animation: maths-holo 6s linear infinite;
            box-shadow: 0 0 0 2px #c084fc inset, 0 2px 8px rgb(192 132 252 / 0.45);
        }

        .maths-special-glitter .maths-special-tag { background: linear-gradient(90deg, #f472b6, #a78bfa, #38bdf8, #34d399, #facc15); }

        @keyframes maths-holo {
            from { background-position: 0% 50%; }
            to { background-position: 300% 50%; }
        }

        .maths-glitter { animation: maths-glitter 3s linear infinite; }

        @keyframes maths-glitter {
            0% { filter: hue-rotate(0deg) saturate(1.5) brightness(1.1) var(--sticker-outline); }
            50% { filter: hue-rotate(180deg) saturate(1.9) brightness(1.3) var(--sticker-outline); }
            100% { filter: hue-rotate(360deg) saturate(1.5) brightness(1.1) var(--sticker-outline); }
        }

        .maths-glitter::before,
        .maths-glitter::after {
            content: '✨';
            position: absolute;
            font-size: 0.35em;
            animation: maths-twinkle 1.6s ease-in-out infinite;
            pointer-events: none;
        }

        .maths-glitter::before { top: -0.15em; right: -0.2em; }
        .maths-glitter::after { bottom: -0.05em; left: -0.2em; animation-delay: 0.8s; }

        @keyframes maths-twinkle {
            0%, 100% { opacity: 0; transform: scale(0.4) rotate(0deg); }
            50% { opacity: 1; transform: scale(1.1) rotate(25deg); }
        }

        /* Stickers that can't be bought yet don't sparkle. */
        [data-poor] .maths-glitter { animation: none; }
        [data-poor] .maths-glitter::before,
        [data-poor] .maths-glitter::after { display: none; }

        /* The easter egg gift: a wobbling sticker somewhere on screen. */
        .maths-gift {
            position: fixed;
            z-index: 50;
            font-size: 4.5rem;
            cursor: pointer;
            background: none;
            border: 0;
            padding: 0;
            animation: maths-wobble 1.2s ease-in-out infinite;
        }

        @keyframes maths-wobble {
            0%, 100% { rotate: -8deg; }
            50% { rotate: 8deg; }
        }

        /* Wobbles like a normal gift, and shimmers like a glitter sticker. */
        .maths-gift-mega {
            font-size: 7rem;
            animation: maths-wobble 1.2s ease-in-out infinite, maths-glitter 3s linear infinite;
        }

        .maths-gift-tag {
            position: absolute;
            top: 0;
            right: -0.5rem;
            padding: 0.1rem 0.5rem;
            border-radius: 9999px;
            border: 2px solid #fff;
            background: var(--color-primary);
            color: #fff;
            font-size: 0.9rem;
            font-weight: 900;
            letter-spacing: 0.05em;
            rotate: 12deg;
        }

        .maths-gift-reward {
            position: fixed;
            z-index: 60;
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--color-primary);
            pointer-events: none;
            white-space: nowrap;
        }

        .maths-paper {
            background-color: #fff;
            background-image: radial-gradient(rgb(0 0 0 / 0.08) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
        }

        /* Celebrations use plain CSS, so they don't depend on newly compiled Tailwind classes. */
        .maths-confetti {
            position: fixed;
            z-index: 60;
            pointer-events: none;
            line-height: 1;
        }

        .maths-banner {
            position: absolute;
            left: 50%;
            bottom: 100%;
            margin-bottom: 1.5rem;
            white-space: nowrap;
            font-family: var(--font-sans);
            font-size: 2rem;
            font-weight: 800;
            color: var(--color-primary);
            pointer-events: none;
        }

        .maths-party {
            position: fixed;
            inset: 0;
            z-index: 55;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            background: radial-gradient(circle, rgb(255 251 235 / 0.97), rgb(254 41 119 / 0.9));
            cursor: pointer;
            text-align: center;
        }

        .maths-party-trophy { font-size: 10rem; line-height: 1; }
        .maths-party-title { font-size: 3.5rem; font-weight: 900; color: #fff; text-shadow: 0 4px 0 rgb(0 0 0 / 0.2); }
        .maths-party-hint { font-size: 1.25rem; font-weight: 700; color: rgb(255 255 255 / 0.85); opacity: 0; transition: opacity 0.3s; }
    </style>
</head>
{{-- The progress lives on the profile: the page starts from what was saved there, and sends every change back. --}}
<body
    class="h-full antialiased text-gray-900 select-none touch-manipulation"
    :data-maths-state="$state"
    :data-maths-save="$saveUri"
>
    <div class="h-full flex flex-col">
        {{-- One bar holds the menu, the tables to practise and the points. It is always visible, so switching between sums and the sticker paper is possible at any time. --}}
        <div class="px-4 pt-4" style="padding-top: max(16px, env(safe-area-inset-top))">
        <header class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 bg-white rounded-2xl p-1.5 shadow-sm">
            <nav class="flex gap-1">
                <button
                    type="button"
                    data-maths-tab="exercise"
                    class="px-4 py-2 rounded-xl font-bold text-lg cursor-pointer transition text-gray-500 hover:text-primary data-active:bg-primary data-active:text-white data-active:shadow-md data-active:-translate-y-0.5"
                >✏️ Sommen</button>
                <button
                    type="button"
                    data-maths-tab="paper"
                    class="px-4 py-2 rounded-xl font-bold text-lg cursor-pointer transition text-gray-500 hover:text-primary data-active:bg-primary data-active:text-white data-active:shadow-md data-active:-translate-y-0.5"
                >🖼️ Stickers</button>
            </nav>
            <div class="flex flex-wrap justify-center gap-1.5 py-1">
                <button
                    :foreach="range(2, 10) as $table"
                    type="button"
                    :data-maths-table="$table"
                    aria-pressed="false"
                    class="group/table relative w-11 h-11 rounded-xl font-bold text-xl cursor-pointer transition border-2 border-dashed border-gray-300 text-gray-300 line-through decoration-2 hover:border-gray-400 hover:text-gray-400 data-active:border-solid data-active:border-primary data-active:bg-primary data-active:text-white data-active:no-underline data-active:shadow-md data-active:-translate-y-0.5"
                >
                    {{ $table }}
                    <span class="hidden group-data-active/table:flex absolute -top-1.5 -right-1.5 w-5 h-5 items-center justify-center rounded-full bg-green-500 border-2 border-white text-white text-[10px] no-underline">✓</span>
                </button>
            </div>
            <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-100">
                <span class="text-2xl">🪙</span>
                <span id="maths-points" class="font-mono text-2xl font-bold tabular-nums">0</span>
            </div>
        </header>
        </div>

        {{-- Exercise view: one sum in the middle, answered with the keyboard. --}}
        <main id="maths-exercise" class="flex-1 min-h-0 flex flex-col items-center gap-6 px-4 py-6 overflow-y-auto">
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
            </div>
        </main>

        {{-- Sticker paper: stickers to buy on the left, the paper on the right. Tap a sticker to pick it, then tap the paper to stick it. Stuck stickers can be dragged around. --}}
        <main id="maths-paper-view" class="hidden flex-1 min-h-0 gap-4 p-4" style="padding-bottom: max(16px, env(safe-area-inset-bottom))">
            <aside class="maths-sticker-list w-36 shrink-0 overflow-y-auto flex flex-col gap-3">
                {{-- Special slots are filled by the script from their pool and moved to a random spot in the column. --}}
                <x-template :foreach="$specials as $special">
                    <button
                        :foreach="$special->slotNumbers() as $slot"
                        type="button"
                        data-maths-sticker=""
                        :data-maths-special="$special->kind"
                        :data-maths-slot="(string) $slot"
                        :data-pool="$special->poolJson()"
                        :data-price="$special->price"
                        :class="'maths-special-' . $special->kind"
                        class="maths-special relative flex flex-col items-center gap-1 px-4 py-3 rounded-2xl cursor-pointer transition border-4 border-transparent data-selected:border-primary data-[poor]:cursor-not-allowed"
                    >
                        <span class="maths-special-tag">{{ $special->tag }}</span>
                        <span class="sticker relative inline-block text-5xl"></span>
                        <span class="font-mono text-sm font-bold text-gray-600">🪙 {{ $special->price }}</span>
                    </button>
                </x-template>
                <button
                    :foreach="$stickers as $sticker"
                    type="button"
                    :data-maths-sticker="$sticker->emoji"
                    :data-price="$sticker->price"
                    class="flex flex-col items-center gap-1 px-4 py-3 rounded-2xl bg-white shadow-sm cursor-pointer transition border-4 border-transparent data-selected:border-primary data-[poor]:cursor-not-allowed"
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
            const DEFAULT_STATE = { points: 0, tables: [2, 3, 4, 5, 10], stickers: [], view: 'exercise', solved: 0 };

            const SAVE_URL = document.body.dataset.mathsSave;

            const parse = (json) => {
                try {
                    return JSON.parse(json ?? '');
                } catch {
                    return null;
                }
            };

            // Progress used to be kept in this browser only; it's carried over to the profile the first time.
            const serverState = parse(document.body.dataset.mathsState);
            const legacyState = serverState ? null : parse(localStorage.getItem(STORAGE));

            const state = { ...DEFAULT_STATE, ...(serverState ?? legacyState ?? {}) };

            // Saving is debounced, and skipped when nothing changed since the last successful save.
            let savedJson = serverState ? JSON.stringify(state) : null;
            let saveTimer = null;

            const flush = () => {
                clearTimeout(saveTimer);
                saveTimer = null;

                const json = JSON.stringify(state);

                if (json === savedJson) return;

                fetch(SAVE_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                    body: json,
                    keepalive: true,
                }).then((response) => {
                    if (!response.ok) throw new Error(`Saving failed: ${response.status}`);

                    savedJson = json;

                    if (legacyState) localStorage.removeItem(STORAGE);
                }).catch(() => {
                    // Try again in a bit, e.g. when the connection dropped.
                    saveTimer ??= setTimeout(flush, 5000);
                });
            };

            const save = () => {
                clearTimeout(saveTimer);
                saveTimer = setTimeout(flush, 500);
            };

            // Don't lose the last change when the tab is closed or put away.
            addEventListener('pagehide', flush);
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'hidden') flush();
            });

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

            // Special stickers (XL, glitter): a few of each kind at a time, replaced one by one as they're bought.
            // Their stickers are kept in state.<kind>Shop and their spots in the column in state.<kind>Spots.

            const specialButtons = [...document.querySelectorAll('[data-maths-special]')];
            const normalButtons = [...document.querySelectorAll('[data-maths-sticker]:not([data-maths-special])')];
            const pools = {};

            specialButtons.forEach((button) => {
                pools[button.dataset.mathsSpecial] ??= JSON.parse(button.dataset.pool);
            });

            const shopOf = (kind) => (state[`${kind}Shop`] ??= []);
            const spotsOf = (kind) => (state[`${kind}Spots`] ??= []);
            const takenSpots = () => Object.keys(pools).flatMap(spotsOf);

            const draw = (options, exclude) => {
                const remaining = options.filter((option) => !exclude.includes(option));

                return remaining[random(0, remaining.length - 1)];
            };

            // Each special sticker sits at a random spot between the normal stickers, so they're something to find.
            const drawSpot = () => draw(normalButtons.map((_, index) => index), takenSpots());

            const renderSpecialShop = () => {
                // Forget slots that no longer exist, e.g. when a kind is sold fewer at a time than before.
                Object.keys(pools).forEach((kind) => {
                    const slots = specialButtons.filter((button) => button.dataset.mathsSpecial === kind).length;
                    shopOf(kind).length = Math.min(shopOf(kind).length, slots);
                    spotsOf(kind).length = Math.min(spotsOf(kind).length, slots);
                });

                specialButtons.forEach((button) => {
                    const kind = button.dataset.mathsSpecial;
                    const slot = Number(button.dataset.mathsSlot);
                    const shop = shopOf(kind);
                    const spots = spotsOf(kind);

                    if (!pools[kind].includes(shop[slot])) shop[slot] = draw(pools[kind], shop);
                    if (normalButtons[spots[slot]] === undefined) spots[slot] = drawSpot();

                    const element = button.querySelector('.sticker');
                    element.textContent = shop[slot];
                    element.classList.toggle('maths-glitter', kind === 'glitter');
                    button.dataset.mathsSticker = shop[slot];
                    normalButtons[spots[slot]].before(button);
                });

                save();
            };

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

            // A sum that's right the first time is worth 2 points, otherwise 1.
            let firstTry = true;

            const renderTables = () => {
                tableButtons.forEach((button) => {
                    const active = state.tables.includes(Number(button.dataset.mathsTable));
                    button.toggleAttribute('data-active', active);
                    button.setAttribute('aria-pressed', active);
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

                    // The number of the chosen table is always on the right: "7 × 6" and "42 ÷ 6" when practising 6.
                    if (Math.random() < 0.5) {
                        next = { text: `${other} × ${table}`, result: table * other };
                    } else {
                        next = { text: `${table * other} ÷ ${table}`, result: other };
                    }

                    if (next.text !== question?.text) break;
                }

                question = next;
                answer = '';
                solving = false;
                firstTry = true;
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

            // Celebrations

            const CONFETTI = ['🎉', '⭐', '✨', '🎊', '🌟', '🪙', '💥', '🥳'];

            const confetti = (x, y, { count, distance, size, duration }) => {
                for (let i = 0; i < count; i++) {
                    const piece = document.createElement('span');
                    piece.className = 'maths-confetti';
                    piece.textContent = CONFETTI[random(0, CONFETTI.length - 1)];
                    piece.style.left = `${x}px`;
                    piece.style.top = `${y}px`;
                    piece.style.fontSize = `${size * (0.6 + Math.random() * 0.8)}rem`;
                    document.body.append(piece);

                    // Fly outwards, then fall down while spinning and fading.
                    const angle = Math.random() * Math.PI * 2;
                    const reach = distance * (0.4 + Math.random() * 0.6);
                    const dx = Math.cos(angle) * reach;
                    const dy = Math.sin(angle) * reach - distance * 0.3;
                    const spin = random(-540, 540);

                    piece.animate([
                        { transform: 'translate(-50%, -50%) scale(0.3) rotate(0deg)', opacity: 1 },
                        { transform: `translate(calc(-50% + ${dx}px), calc(-50% + ${dy}px)) scale(1) rotate(${spin / 2}deg)`, opacity: 1, offset: 0.35 },
                        { transform: `translate(calc(-50% + ${dx * 1.2}px), calc(-50% + ${dy + distance * 0.9}px)) scale(0.8) rotate(${spin}deg)`, opacity: 0 },
                    ], {
                        duration: duration * (0.7 + Math.random() * 0.6),
                        easing: 'cubic-bezier(0.2, 0.7, 0.4, 1)',
                    }).finished.then(() => piece.remove());
                }
            };

            // Every 10th correct answer: a burst of confetti from the sum, with a banner.
            const celebrate = (count) => {
                const rect = sumElement.getBoundingClientRect();
                confetti(rect.left + rect.width / 2, rect.top + rect.height / 2, { count: 45, distance: 260, size: 2.5, duration: 1600 });

                const banner = document.createElement('span');
                banner.className = 'maths-banner';
                banner.textContent = `🎉 Al ${count} sommen juist! 🎉`;
                sumElement.append(banner);

                banner.animate([
                    { transform: 'translateX(-50%) scale(0) rotate(-10deg)', opacity: 0 },
                    { transform: 'translateX(-50%) scale(1.25) rotate(4deg)', opacity: 1, offset: 0.2 },
                    { transform: 'translateX(-50%) scale(1) rotate(0deg)', opacity: 1, offset: 0.35 },
                    { transform: 'translateX(-50%) scale(1) rotate(0deg)', opacity: 1, offset: 0.85 },
                    { transform: 'translateX(-50%) scale(0.8) translateY(-20px)', opacity: 0 },
                ], { duration: 2200, easing: 'ease-out' }).finished.then(() => banner.remove());
            };

            // Every 100th correct answer: a full-screen party that stays until it's tapped.
            let closeParty = null;

            const party = (count) => {
                const overlay = document.createElement('div');
                overlay.className = 'maths-party';
                // Built with DOM calls: HTML tags inside this script would confuse the view parser.
                for (const [className, text] of [
                    ['maths-party-trophy', '🏆'],
                    ['maths-party-title', `${count} sommen juist!`],
                    ['maths-party-hint', 'Tik om verder te gaan'],
                ]) {
                    const line = document.createElement('div');
                    line.className = className;
                    line.textContent = text;
                    overlay.append(line);
                }

                document.body.append(overlay);

                overlay.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 300 });
                overlay.querySelector('.maths-party-trophy').animate([
                    { transform: 'scale(0) rotate(-30deg)' },
                    { transform: 'scale(1.3) rotate(10deg)', offset: 0.6 },
                    { transform: 'scale(1) rotate(0deg)' },
                ], { duration: 800, easing: 'ease-out' });
                overlay.querySelector('.maths-party-trophy').animate([
                    { transform: 'translateY(0)' },
                    { transform: 'translateY(-16px)' },
                    { transform: 'translateY(0)' },
                ], { duration: 1200, delay: 800, iterations: Infinity, easing: 'ease-in-out' });

                // Bursts from all over the screen for a few seconds.
                let bursts = 0;
                const fireworks = setInterval(() => {
                    confetti(random(10, 90) / 100 * innerWidth, random(15, 70) / 100 * innerHeight, { count: 30, distance: 220, size: 2.5, duration: 1800 });

                    if (++bursts >= 10) clearInterval(fireworks);
                }, 350);

                // Only allow closing after a moment, so a fast key press doesn't skip the party.
                setTimeout(() => {
                    overlay.querySelector('.maths-party-hint').style.opacity = 1;

                    closeParty = () => {
                        closeParty = null;
                        clearInterval(fireworks);
                        overlay.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 250 }).finished.then(() => overlay.remove());
                        nextQuestion();
                    };

                    overlay.addEventListener('click', () => closeParty?.());
                }, 1500);
            };

            // Easter egg: now and then a sum right on the first try drops a gift somewhere on screen, worth 5 extra points.

            // A rarer mega gift is bigger, sparkles, and is worth more. Chances are per sum right on the first try.
            const GIFTS = {
                normal: { chance: 0.04, points: 5, label: 'Cadeautje' },
                mega: { chance: 0.02, points: 10, label: 'Megacadeau' },
            };

            let gift = null;

            // One roll decides between a mega gift, a normal gift, or nothing, so each keeps its own chance.
            const rollGift = () => {
                const roll = Math.random();

                if (roll < GIFTS.mega.chance) return 'mega';
                if (roll < GIFTS.mega.chance + GIFTS.normal.chance) return 'normal';

                return null;
            };

            const spawnGift = (kind = 'normal') => {
                if (gift || !GIFTS[kind]) return;

                gift = document.createElement('button');
                gift.type = 'button';
                gift.className = kind === 'mega' ? 'maths-gift maths-gift-mega sticker maths-glitter' : 'maths-gift sticker';
                gift.textContent = '🎁';
                gift.dataset.points = GIFTS[kind].points;
                gift.dataset.kind = kind;
                gift.setAttribute('aria-label', GIFTS[kind].label);

                if (kind === 'mega') {
                    const tag = document.createElement('span');
                    tag.className = 'maths-gift-tag';
                    tag.textContent = 'MEGA';
                    gift.append(tag);
                }

                gift.style.left = `${random(8, 85)}vw`;
                gift.style.top = `${random(15, 80)}vh`;
                document.body.append(gift);

                gift.animate([
                    { transform: 'scale(0)' },
                    { transform: 'scale(1.3)', offset: 0.6 },
                    { transform: 'scale(1)' },
                ], { duration: 500, easing: 'ease-out' });

                gift.addEventListener('click', openGift, { once: true });
            };

            const openGift = () => {
                const rect = gift.getBoundingClientRect();
                const x = rect.left + rect.width / 2;
                const y = rect.top + rect.height / 2;

                const points = Number(gift.dataset.points);
                const mega = gift.dataset.kind === 'mega';

                state.points += points;
                save();
                renderPoints();

                confetti(x, y, mega
                    ? { count: 60, distance: 280, size: 2.5, duration: 1600 }
                    : { count: 25, distance: 160, size: 2, duration: 1200 });

                const reward = document.createElement('span');
                reward.className = 'maths-gift-reward';
                reward.textContent = `+${points} 🪙`;
                if (mega) reward.style.fontSize = '3.5rem';
                reward.style.left = `${x}px`;
                reward.style.top = `${y}px`;
                document.body.append(reward);

                reward.animate([
                    { transform: 'translate(-50%, -50%) scale(0.5)', opacity: 1 },
                    { transform: 'translate(-50%, -150%) scale(1.3)', opacity: 1, offset: 0.4 },
                    { transform: 'translate(-50%, -250%) scale(1)', opacity: 0 },
                ], { duration: 1200, easing: 'ease-out' }).finished.then(() => reward.remove());

                const opened = gift;
                gift = null;

                opened.animate([
                    { transform: 'scale(1)', opacity: 1 },
                    { transform: 'scale(1.6)', opacity: 0 },
                ], { duration: 250, easing: 'ease-in' }).finished.then(() => opened.remove());
            };

            const check = () => {
                if (answer === '') return;

                if (Number(answer) === question.result) {
                    solving = true;
                    const reward = firstTry ? 2 : 1;

                    if (firstTry) {
                        const kind = rollGift();
                        if (kind) spawnGift(kind);
                    }

                    state.points += reward;
                    state.solved += 1;
                    save();
                    renderPoints();

                    answerElement.setAttribute('data-correct', '');
                    rewardElement.textContent = `+${reward} 🪙`;
                    rewardElement.classList.remove('hidden', 'maths-float');
                    void rewardElement.offsetWidth;
                    rewardElement.classList.add('maths-float');

                    if (state.solved % 100 === 0) {
                        setTimeout(() => party(state.solved), 600);
                    } else if (state.solved % 10 === 0) {
                        celebrate(state.solved);
                        setTimeout(nextQuestion, 2200);
                    } else {
                        setTimeout(nextQuestion, 900);
                    }

                    return;
                }

                firstTry = false;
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

            document.addEventListener('keydown', (event) => {
                if (closeParty && (event.key === 'Enter' || event.key === ' ' || event.key === 'Escape')) {
                    event.preventDefault();
                    closeParty();
                    return;
                }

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
                    ? 'Tik op het blad om hem te plakken!'
                    : (state.stickers.length === 0 ? 'Kies links een sticker' : '');
            };

            const renderSticker = (sticker, index) => {
                const element = document.createElement('span');
                // Stickers bought before kinds existed only had `xl: true`.
                const kind = sticker.kind ?? (sticker.xl ? 'xl' : null);

                element.className = [
                    'sticker absolute cursor-grab',
                    kind === 'xl' ? 'maths-sticker-xl' : 'text-6xl sm:text-7xl',
                    kind === 'glitter' ? 'maths-glitter' : '',
                ].join(' ');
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
                        paperHint.textContent = `Je hebt nog ${button.dataset.price - state.points} 🪙 nodig voor deze`;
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

                    // A bought special sticker makes room in the shop for a new one, at a new spot, never the same one again right away.
                    const kind = selected.dataset.mathsSpecial;

                    if (kind) {
                        const slot = Number(selected.dataset.mathsSlot);
                        sticker.kind = kind;
                        shopOf(kind)[slot] = draw(pools[kind], shopOf(kind));
                        spotsOf(kind)[slot] = drawSpot();
                        renderSpecialShop();
                    }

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

            renderSpecialShop();
            renderPoints();
            renderTables();
            renderPaper();
            nextQuestion();
            showView(state.view);

            // For testing: open the page with ?cadeau or ?megacadeau, or call spawnGift() or spawnGift('mega') in the console.
            window.spawnGift = spawnGift;

            const url = new URL(location.href);

            for (const [param, kind] of [['cadeau', 'normal'], ['megacadeau', 'mega']]) {
                if (!url.searchParams.has(param)) continue;

                url.searchParams.delete(param);
                history.replaceState(null, '', url);
                spawnGift(kind);
            }
        })();
    </script>
</body>
</html>
