<?php
/**
 * @var \App\SecretSanta\Riddle|null $riddle
 * @var int $progress
 * @var int $total
 * @var bool|null $showHint
 * @var bool|null $wrong
 * @var bool|null $solved
 */

use App\SecretSanta\SecretSantaController;

use function Tempest\Router\uri;

$showHint ??= false;
$wrong ??= false;
$solved ??= false;

$state = match (true) {
    $solved => 'solved',
    $wrong => 'wrong',
    default => 'idle',
};

$wrongMessages = [
    'Ho ho… no. Try again!',
    'The elves shake their heads. Not quite!',
    'Rudolph\'s nose blinks red: wrong!',
    'Coal-d. Very coal-d. Try again!',
    'Nope! Santa crossed that one off the list.',
];

$wrongMessage = $wrongMessages[array_rand($wrongMessages)];

$ornamentClass = static fn (int $i): string => match (true) {
    $i < ($progress - 1) || $i === ($progress - 1) && ! $solved => 'bg-gradient-to-br from-red-400 to-red-700 text-white shadow-[0_0_16px_2px_rgba(248,113,113,0.6)]',
    $i === ($progress - 1) => 'bg-gradient-to-br from-red-400 to-red-700 text-white shadow-[0_0_16px_2px_rgba(248,113,113,0.6)] animate-pop',
    $i === $progress => 'bg-gradient-to-br from-amber-200 to-amber-500 text-amber-950 shadow-[0_0_16px_2px_rgba(252,211,77,0.5)] animate-bob',
    default => 'bg-white/10 text-white/40 ring-1 ring-white/15',
};
?>

<section id="riddle" data-state="{{ $state }}" class="flex flex-col gap-6">
    <!-- Progress, one ornament per riddle -->
    <div class="flex flex-col items-center gap-2">
        <div class="flex flex-wrap justify-center gap-3">
            <span
                :foreach="range(0, $total - 1) as $i"
                class="relative grid size-9 place-items-center rounded-full text-sm font-bold transition-all duration-500 before:absolute before:-top-1.5 before:h-2 before:w-3 before:rounded-sm before:bg-amber-300/80"
                :class="$ornamentClass($i)"
            >
                <span :if="$i < $progress">★</span>
                <span :else>{{ $i + 1 }}</span>
            </span>
        </div>
        <span class="text-xs font-medium uppercase tracking-widest text-cream/60">
            {{ min($progress, $total) }} of {{ $total }} unwrapped
        </span>
    </div>

    <!-- The current riddle, or the final reveal once every riddle has been solved -->
    <div :if="$riddle" class="candy-cane rounded-[2rem] p-2 shadow-2xl shadow-black/50" :class="$solved ? 'animate-unwrap' : ''">
        <div class="relative overflow-hidden rounded-[1.6rem] bg-cream px-5 pt-8 pb-6 text-night-900">
            <!-- Holly -->
            <div class="absolute -top-1 -right-1 text-4xl rotate-12 select-none" aria-hidden="true">🌿</div>
            <div class="absolute top-4 right-5 flex gap-0.5 select-none" aria-hidden="true">
                <span class="size-2.5 rounded-full bg-red-600"></span>
                <span class="size-2.5 rounded-full bg-red-600 -mt-1"></span>
                <span class="size-2.5 rounded-full bg-red-600"></span>
            </div>

            <span class="text-xs font-bold uppercase tracking-[0.25em] text-red-700">
                Riddle {{ $progress + 1 }}
            </span>
            <h2 class="mt-1 font-festive text-4xl leading-tight text-pine-800">
                {{ $riddle->title }}
            </h2>

            <p class="mt-4 text-lg leading-relaxed font-medium text-night-800">
                {{ $riddle->question }}
            </p>

            <!-- Sound clues can be replayed as often as needed, see `secret-santa.entrypoint.ts` -->
            <div :if="$riddle->sound" data-sound class="group/sound mt-6 flex items-center gap-4 rounded-2xl bg-pine-800 p-4 text-cream shadow-inner">
                <audio :src="$riddle->sound" preload="auto"></audio>
                <button
                    type="button"
                    data-sound-play
                    class="relative grid size-16 shrink-0 cursor-pointer place-items-center rounded-full bg-gradient-to-b from-red-500 to-red-700 text-2xl shadow-[0_4px_0_#7f1d1d] transition active:translate-y-0.5 active:shadow-[0_2px_0_#7f1d1d]"
                    aria-label="Play the sound"
                >
                    <span class="absolute inset-0 rounded-full ring-4 ring-red-400/60 opacity-0 group-[.is-playing]/sound:animate-ripple"></span>
                    <span class="absolute inset-0 rounded-full ring-4 ring-red-400/40 opacity-0 group-[.is-playing]/sound:animate-ripple [animation-delay:0.4s]"></span>
                    <span class="relative group-[.is-playing]/sound:hidden">▶</span>
                    <span class="relative hidden group-[.is-playing]/sound:inline">🔔</span>
                </button>
                <div class="flex min-w-0 grow flex-col gap-2">
                    <span class="font-semibold">
                        <span class="group-[.is-playing]/sound:hidden">Tap to listen</span>
                        <span class="hidden group-[.is-playing]/sound:inline">Listen…</span>
                    </span>
                    <!-- Equalizer bars that only dance while the sound is playing -->
                    <div class="flex h-6 items-end gap-1" aria-hidden="true">
                        <span
                            :foreach="[40, 75, 55, 100, 65, 85, 45, 70, 95, 50, 80, 60] as $index => $height"
                            class="w-1.5 origin-bottom rounded-full bg-amber-300/40 group-[.is-playing]/sound:bg-amber-300 group-[.is-playing]/sound:animate-equalize"
                            style="height: {{ $height }}%; animation-delay: {{ $index * 0.07 }}s;"
                        ></span>
                    </div>
                    <span data-sound-plays class="text-xs text-cream/60">Play it as often as you like</span>
                </div>
            </div>

            <form
                class="mt-6 flex flex-col gap-4"
                :hx-post="uri([SecretSantaController::class, 'answer'])"
                hx-target="#riddle"
                hx-swap="outerHTML"
                hx-disabled-elt="find button"
            >
                <!-- The input is invisible and laid over the tiles, which mirror what's typed, see `secret-santa.entrypoint.ts` -->
                <label class="relative block cursor-text">
                    <span class="sr-only">Your answer</span>
                    <span data-tiles class="flex flex-wrap justify-center gap-1.5" aria-hidden="true">
                        <span
                            :foreach="range(1, $riddle->length()) as $_"
                            data-tile
                            class="grid h-12 w-9 place-items-center rounded-lg border-2 border-dashed border-pine-800/30 bg-white text-2xl font-bold uppercase text-pine-800 shadow-inner transition-all duration-150"
                        ></span>
                    </span>
                    <input
                        data-answer-input
                        type="text"
                        name="answer"
                        autocomplete="off"
                        autocorrect="off"
                        autocapitalize="off"
                        spellcheck="false"
                        enterkeyhint="go"
                        required
                        class="absolute inset-0 size-full cursor-text opacity-0 text-base"
                    />
                </label>

                <p class="text-center text-xs font-medium text-night-800/50">
                    {{ $riddle->length() }} letters · tap the tiles to type
                </p>

                <p :if="$wrong" role="alert" class="rounded-xl bg-red-100 px-4 py-2 text-center font-semibold text-red-700">
                    {{ $wrongMessage }}
                </p>

                <details :if="$riddle->hint && $showHint" class="group rounded-xl bg-amber-100 px-4 py-2 text-amber-900" open>
                    <summary class="cursor-pointer list-none font-semibold">
                        🦌 Rudolph whispers a hint…
                    </summary>
                    <p class="mt-1">{{ $riddle->hint }}</p>
                </details>

                <button
                    type="submit"
                    class="group relative mt-1 overflow-hidden rounded-2xl bg-gradient-to-b from-red-500 to-red-700 px-6 py-4 text-xl font-bold text-white shadow-[0_6px_0_#7f1d1d] transition active:translate-y-1 active:shadow-[0_2px_0_#7f1d1d] disabled:opacity-70"
                >
                    <span class="relative z-10 inline-flex items-center gap-2">
                        Unwrap <span class="inline-block transition-transform group-active:rotate-12">🎁</span>
                    </span>
                    <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/30 to-transparent animate-shine"></span>
                </button>
            </form>
        </div>
    </div>
    <div :else class="candy-cane rounded-[2rem] p-2 shadow-2xl shadow-black/50" :class="$solved ? 'animate-unwrap' : ''">
        <div class="relative overflow-hidden rounded-[1.6rem] bg-cream px-5 py-10 text-center text-night-900">
            <div class="text-7xl animate-bob">🎁</div>
            <h2 class="mt-4 font-festive text-5xl leading-tight text-red-700">
                You did it!
            </h2>
            <p class="mt-4 text-lg font-medium leading-relaxed">
                Every riddle solved, every word found. Your gift is waiting for you…
            </p>
            <p class="mt-4 rounded-xl bg-pine-800 px-4 py-3 font-semibold text-cream">
                🎄 Look under the tree! 🎄
            </p>
            <p class="mt-6 text-sm text-night-800/60">Merry Christmas from your Secret Santa ❤️</p>
        </div>
    </div>
</section>
