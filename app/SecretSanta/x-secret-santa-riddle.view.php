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
    'Ho ho… nee. Probeer opnieuw!',
    'De elfjes schudden hun hoofd. Net niet!',
    'Rudolphs neus knippert rood: fout!',
    'Brrr, ijskoud! Probeer opnieuw!',
    'Nee hoor! De Kerstman heeft die doorgestreept.',
];

$wrongMessage = $wrongMessages[array_rand($wrongMessages)];

$ornamentClass = static fn (int $i): string => match (true) {
    $i < ($progress - 1) || $i === ($progress - 1) && ! $solved => 'bg-gradient-to-br from-red-400 to-red-700 text-white shadow-[0_0_16px_2px_rgba(248,113,113,0.6)]',
    $i === ($progress - 1) => 'bg-gradient-to-br from-red-400 to-red-700 text-white shadow-[0_0_16px_2px_rgba(248,113,113,0.6)] animate-pop',
    $i === $progress => 'bg-gradient-to-br from-amber-200 to-amber-500 text-amber-950 shadow-[0_0_16px_2px_rgba(252,211,77,0.5)] animate-bob',
    default => 'bg-gradient-to-br from-night-700 to-night-900 text-cream/80 ring-2 ring-cream/50 shadow-md shadow-black/40',
};
?>

<section id="riddle" data-state="{{ $state }}" class="flex min-h-0 grow flex-col gap-4">
    <!-- The current riddle, or the final reveal once every riddle has been solved -->
    <div :if="$riddle" class="candy-cane flex min-h-0 grow flex-col rounded-[2rem] p-2 shadow-2xl shadow-black/50" :class="$solved ? 'animate-unwrap' : ''">
        <!-- On very small screens, the card's content scrolls instead of the page -->
        <div class="relative flex min-h-0 grow flex-col overflow-y-auto overscroll-contain rounded-[1.6rem] bg-cream px-5 pt-8 pb-6 text-night-900">
            <!-- Holly -->
            <div class="absolute -top-1 -right-1 text-4xl rotate-12 select-none" aria-hidden="true">🌿</div>
            <div class="absolute top-4 right-5 flex gap-0.5 select-none" aria-hidden="true">
                <span class="size-2.5 rounded-full bg-red-600"></span>
                <span class="size-2.5 rounded-full bg-red-600 -mt-1"></span>
                <span class="size-2.5 rounded-full bg-red-600"></span>
            </div>

            <span class="text-xs font-bold uppercase tracking-[0.25em] text-red-700">
                Raadsel {{ $progress + 1 }}
            </span>
            <p :if="$riddle->question" class="mt-2 text-lg leading-relaxed font-medium text-night-800">
                {{ $riddle->question }}
            </p>

            <!-- Image clues take up the space that's left in the card, and open full screen when tapped, see `secret-santa.entrypoint.ts` -->
            <div :if="$riddle->image" data-image class="mt-4 flex min-h-40 grow flex-col">
                <button
                    type="button"
                    data-image-open
                    class="group/image relative grow cursor-zoom-in overflow-hidden rounded-2xl bg-pine-800 p-1.5 shadow-inner"
                    aria-label="Bekijk de foto in het groot"
                >
                    <img :src="$riddle->image" alt="" class="absolute inset-1.5 size-[calc(100%-0.75rem)] rounded-xl object-contain"/>
                    <span class="absolute right-3 bottom-3 rounded-full bg-night-900/70 px-2.5 py-1 text-xs font-semibold text-cream backdrop-blur">
                        🔍 Tik om te vergroten
                    </span>
                </button>
                <dialog data-image-dialog class="m-0 size-full max-h-none max-w-none cursor-zoom-out bg-transparent p-4 backdrop:bg-night-900/95">
                    <img :src="$riddle->image" alt="" class="size-full object-contain"/>
                </dialog>
            </div>

            <!-- Sound clues can be replayed as often as needed, see `secret-santa.entrypoint.ts` -->
            <div :if="$riddle->sound" data-sound class="group/sound mt-6 flex items-center gap-4 rounded-2xl bg-pine-800 p-4 text-cream shadow-inner">
                <audio :src="$riddle->sound" preload="auto"></audio>
                <button
                    type="button"
                    data-sound-play
                    class="relative grid size-16 shrink-0 cursor-pointer place-items-center rounded-full bg-gradient-to-b from-red-500 to-red-700 text-2xl shadow-[0_4px_0_#7f1d1d] transition active:translate-y-0.5 active:shadow-[0_2px_0_#7f1d1d]"
                    aria-label="Speel het geluid af"
                >
                    <span class="absolute inset-0 rounded-full ring-4 ring-red-400/60 opacity-0 group-[.is-playing]/sound:animate-ripple"></span>
                    <span class="absolute inset-0 rounded-full ring-4 ring-red-400/40 opacity-0 group-[.is-playing]/sound:animate-ripple [animation-delay:0.4s]"></span>
                    <span class="relative group-[.is-playing]/sound:hidden">▶</span>
                    <span class="relative hidden group-[.is-playing]/sound:inline">🔔</span>
                </button>
                <div class="flex min-w-0 grow flex-col gap-2">
                    <span class="font-semibold">
                        <span class="group-[.is-playing]/sound:hidden">Tik om te luisteren</span>
                        <span class="hidden group-[.is-playing]/sound:inline">Luister…</span>
                    </span>
                    <!-- Equalizer bars that only dance while the sound is playing -->
                    <div class="flex h-6 items-end gap-1" aria-hidden="true">
                        <span
                            :foreach="[40, 75, 55, 100, 65, 85, 45, 70, 95, 50, 80, 60] as $index => $height"
                            class="w-1.5 origin-bottom rounded-full bg-amber-300/40 group-[.is-playing]/sound:bg-amber-300 group-[.is-playing]/sound:animate-equalize"
                            style="height: {{ $height }}%; animation-delay: {{ $index * 0.07 }}s;"
                        ></span>
                    </div>
                </div>
            </div>

            <form
                class="mt-auto flex flex-col gap-4 pt-6"
                :hx-post="uri([SecretSantaController::class, 'answer'])"
                hx-target="#riddle"
                hx-swap="outerHTML"
                hx-disabled-elt="find button"
            >
                <!-- The input is invisible and laid over the tiles, which mirror what's typed, see `secret-santa.entrypoint.ts` -->
                <label class="relative block cursor-text">
                    <span class="sr-only">Jouw antwoord</span>
                    <!-- One row of tiles per part of the answer. Every tile is as wide as the longest row allows, see `[data-tiles]` in `secret-santa.entrypoint.css` -->
                    <span data-tiles class="flex flex-col items-center" style="--tiles: {{ max($riddle->rows()) }};" aria-hidden="true">
                        <span :foreach="$riddle->rows() as $row" class="flex justify-center">
                            <span
                                :foreach="range(1, $row) as $_"
                                data-tile
                                class="grid aspect-[3/4] shrink-0 place-items-center rounded-md border-2 border-dashed border-pine-800/30 bg-white font-bold uppercase text-pine-800 shadow-inner transition-all duration-150"
                            ></span>
                        </span>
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

                <p :if="$wrong" role="alert" class="rounded-xl bg-red-100 px-4 py-2 text-center font-semibold text-red-700">
                    {{ $wrongMessage }}
                </p>

                <details :if="$riddle->hint && $showHint" class="group rounded-xl bg-amber-100 px-4 py-2 text-amber-900" open>
                    <summary class="cursor-pointer list-none font-semibold">
                        🦌 Rudolph fluistert een hint…
                    </summary>
                    <p class="mt-1">{{ $riddle->hint }}</p>
                </details>

                <button
                    type="submit"
                    class="group relative mt-1 overflow-hidden rounded-2xl bg-gradient-to-b from-red-500 to-red-700 px-6 py-4 text-xl font-bold text-white shadow-[0_6px_0_#7f1d1d] transition active:translate-y-1 active:shadow-[0_2px_0_#7f1d1d] disabled:opacity-70"
                >
                    <span class="relative z-10 inline-flex items-center gap-2">
                        Uitpakken <span class="inline-block transition-transform group-active:rotate-12">🎁</span>
                    </span>
                    <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/30 to-transparent animate-shine"></span>
                </button>
            </form>
        </div>
    </div>
    <div :else class="candy-cane flex min-h-0 grow flex-col rounded-[2rem] p-2 shadow-2xl shadow-black/50" :class="$solved ? 'animate-unwrap' : ''">
        <div class="relative flex min-h-0 grow flex-col items-center justify-center overflow-y-auto overscroll-contain rounded-[1.6rem] bg-cream px-5 py-10 text-center text-night-900">
            <div class="text-7xl animate-bob">🎁</div>
            <h2 class="mt-4 font-festive text-5xl leading-tight text-red-700">
                Het is je gelukt!
            </h2>
            <p class="mt-4 text-lg font-medium leading-relaxed">
                Elk raadsel opgelost, elk woord gevonden. Je cadeau wacht op je…
            </p>
            <p class="mt-4 rounded-xl bg-pine-800 px-4 py-3 font-semibold text-cream">
                🎄 Kijk onder de kerstboom! 🎄
            </p>
            <p class="mt-6 text-sm text-night-800/60">Vrolijk kerstfeest van je Secret Santa ❤️</p>
        </div>
    </div>

    <!-- Progress, one ornament per riddle. It stays on one row and scrolls sideways when there are many, see `secret-santa.entrypoint.ts` -->
    <div data-tracker class="-mx-4 flex shrink-0 justify-center-safe gap-3 overflow-x-auto px-4 pt-3 pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        <span
            :foreach="range(0, $total - 1) as $i"
            :data-current="$i === $progress ? 'true' : 'false'"
            class="relative grid size-9 shrink-0 place-items-center rounded-full text-sm font-bold transition-all duration-500 before:absolute before:-top-1.5 before:h-2 before:w-3 before:rounded-sm before:bg-amber-300/80"
            :class="$ornamentClass($i)"
        >
            <span :if="$i < $progress">★</span>
            <span :else>{{ $i + 1 }}</span>
        </span>
    </div>
</section>
