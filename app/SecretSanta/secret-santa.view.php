<?php
/**
 * @var \App\SecretSanta\Riddle|null $riddle
 * @var int $progress
 * @var int $total
 * @var bool $showHint
 */

$bulbColors = ['bg-red-500 shadow-red-400', 'bg-amber-300 shadow-amber-200', 'bg-emerald-400 shadow-emerald-300', 'bg-sky-400 shadow-sky-300', 'bg-fuchsia-400 shadow-fuchsia-300'];
?>

<!doctype html>
<html lang="nl" class="bg-night-900">
<head>
    <title>Secret Santa 🎅</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover"/>
    <meta name="theme-color" content="#081627"/>
    <meta name="robots" content="noindex"/>
    <meta name="apple-mobile-web-app-capable" content="yes"/>
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent"/>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🎁</text></svg>"/>

    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Mountains+of+Christmas:wght@700&family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet"/>

    <script src="https://cdn.jsdelivr.net/npm/htmx.org@2.0.6/dist/htmx.min.js" integrity="sha384-Akqfrbj/HpNVo8k11SXBb6TlBWmXXlYQrCSqEWmyKJe+hDm3Z/B2WVG4smwBkRVm" crossorigin="anonymous"></script>
    <x-vite-tags entrypoint="app/SecretSanta/secret-santa.entrypoint.css"/>
    <x-vite-tags entrypoint="app/SecretSanta/secret-santa.entrypoint.ts"/>
</head>
<!-- While the keyboard is open, the page shrinks to the part of the screen above it, see `--viewport-height` in `secret-santa.entrypoint.ts` -->
<body class="flex h-(--viewport-height,100dvh) flex-col overflow-hidden overscroll-none font-santa text-cream antialiased bg-gradient-to-b from-night-900 via-night-700 to-pine-900 selection:bg-red-500/60">

<!-- Falling snow and confetti are drawn on these, see `secret-santa.entrypoint.ts` -->
<canvas id="snow" class="pointer-events-none fixed inset-0 z-0 size-full"></canvas>
<canvas id="confetti" class="pointer-events-none fixed inset-0 z-50 size-full"></canvas>

<!-- Stars -->
<div class="pointer-events-none fixed inset-0 z-0 stars"></div>

<!-- Moon -->
<div class="pointer-events-none fixed top-20 -right-8 z-0 size-32 rounded-full bg-amber-50 shadow-[0_0_80px_20px_rgba(255,244,214,0.25)] opacity-90">
    <div class="absolute top-6 left-8 size-5 rounded-full bg-amber-100"></div>
    <div class="absolute top-16 left-14 size-8 rounded-full bg-amber-100"></div>
    <div class="absolute top-10 left-20 size-3 rounded-full bg-amber-100"></div>
</div>

<!-- String of lights -->
<div class="relative z-10 h-14 shrink-0 overflow-hidden pt-[env(safe-area-inset-top)]">
    <svg class="absolute inset-x-0 top-[env(safe-area-inset-top)] h-10 w-full" viewBox="0 0 400 40" preserveAspectRatio="none">
        <path d="M0 4 Q 33 30 66 4 T 133 4 T 200 4 T 266 4 T 333 4 T 400 4" fill="none" stroke="#1d3b2a" stroke-width="2"/>
    </svg>
    <div class="relative flex justify-around px-1">
        <span
            :foreach="range(0, 11) as $i"
            class="relative block h-5 w-3 rounded-b-full shadow-[0_0_14px_4px] animate-twinkle before:absolute before:-top-1.5 before:left-1/2 before:h-2 before:w-2 before:-translate-x-1/2 before:rounded-sm before:bg-stone-500"
            :class="$bulbColors[$i % count($bulbColors)]"
            style="margin-top: {{ $i % 2 === 0 ? 14 : 6 }}px; animation-delay: {{ fmod($i * 0.37, 2) }}s;"
        ></span>
    </div>
</div>

<!-- The page never scrolls, the riddle card takes up all the height that's left -->
<main class="relative z-10 mx-auto flex min-h-0 w-full max-w-md grow flex-col px-4 pb-[max(1rem,env(safe-area-inset-bottom))]">
    <x-secret-santa-riddle
        :riddle="$riddle"
        :progress="$progress"
        :total="$total"
        :showHint="$showHint"
    />
</main>

<!-- Snowy hills with a little forest -->
<div class="pointer-events-none fixed inset-x-0 bottom-0 z-0">
    <svg class="block w-full" viewBox="0 0 400 160" preserveAspectRatio="xMidYMax slice">
        <g fill="#0d2a1f">
            <path d="M30 120 l14 -40 l14 40 z M36 100 l8 -32 l8 32 z"/>
            <path d="M80 112 l18 -52 l18 52 z M88 88 l10 -38 l10 38 z"/>
            <path d="M300 112 l16 -46 l16 46 z M307 90 l9 -34 l9 34 z"/>
            <path d="M350 122 l12 -34 l12 34 z"/>
        </g>
        <path d="M0 120 Q 100 80 200 112 T 400 100 V160 H0 z" fill="#dfe9f5"/>
        <path d="M0 138 Q 120 110 240 136 T 400 128 V160 H0 z" fill="#ffffff"/>
    </svg>
</div>

</body>
</html>
