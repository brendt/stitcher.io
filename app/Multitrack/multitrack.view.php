<?php
/**
 * @var string $downloadUrl
 * @var string $releasesUrl
 * @var \App\Multitrack\MultitrackConfig $config
 */

use App\Multitrack\License\Customer\CustomerController;

use function Tempest\Router\uri;

$sources = [
    ['label' => 'Microphones', 'text' => 'Built-in, USB or the one in your webcam.', 'color' => 'bg-lane-audio'],
    ['label' => 'Audio interfaces', 'text' => 'Every input its own file.', 'color' => 'bg-lane-audio'],
    ['label' => 'System audio', 'text' => 'The full mix of everything your Mac plays.', 'color' => 'bg-lane-audio'],
    ['label' => 'Per-app audio', 'text' => 'Each app on its own track.', 'color' => 'bg-lane-app'],
    ['label' => 'Displays & windows', 'text' => 'Full displays, or single app windows.', 'color' => 'bg-lane-video'],
    ['label' => 'Webcams', 'text' => 'At the camera\'s native resolution.', 'color' => 'bg-lane-video'],
];

$features = [
    [
        'title' => 'In sync, always',
        'text' => 'Every source starts and stops at the exact same moment. Drop the files in your editor and they line up. No clapping, no manual alignment.',
    ],
    [
        'title' => 'Lightweight',
        'text' => 'A native engine written in Rust, with hardware video encoding. It stays out of the way of the game, call or stream you\'re recording.',
    ],
    [
        'title' => 'Crash-safe',
        'text' => 'Files are written as a stream. If your Mac crashes or loses power mid-session, everything up to that moment is still there.',
    ],
    [
        'title' => 'Lossless audio',
        'text' => 'FLAC at 24-bit, at your device\'s own sample rate. No processing, no resampling: just the raw signal.',
    ],
    [
        'title' => 'Scenes',
        'text' => 'Save a setup per use case: "Podcast", "Gaming", "Work".',
    ],
    [
        'title' => 'Warns you in time',
        'text' => 'Clipping, a silent mic, an unplugged device, dropped frames or a disk running full: you\'ll see it on the track while it happens.',
    ],
];

$files = [
    ['name' => 'built-in-retina-display.mov', 'color' => 'bg-lane-video'],
    ['name' => 'system-audio.flac', 'color' => 'bg-lane-audio'],
    ['name' => 'app-rustrover.mov', 'color' => 'bg-lane-app'],
    ['name' => 'app-spotify.flac', 'color' => 'bg-lane-app'],
    ['name' => 'scarlett-2i2-usb-in1.flac', 'color' => 'bg-lane-audio'],
    ['name' => 'scarlett-2i2-usb-in2.flac', 'color' => 'bg-lane-audio'],
];
?>

<!doctype html>
<html lang="en" class="bg-white scroll-smooth">
<head>
    <title>Multitrack Recorder for macOS</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="Record your microphones, audio interfaces, screen, webcam, system audio and individual apps at once, each into its own synchronized file."/>
    <meta name="theme-color" content="#ffffff"/>
    <meta property="og:title" content="Multitrack Recorder"/>
    <meta property="og:description" content="Record everything at once, each source into its own perfectly synced file."/>
    <meta property="og:image" :content="uri('/multitrack/meta.jpg')"/>
    <meta property="og:image:width" content="2400"/>
    <meta property="og:image:height" content="1260"/>
    <meta property="og:image:alt" content="Multitrack Recorder: We'll fix it in post"/>
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:image" :content="uri('/multitrack/meta.jpg')"/>
    <link rel="icon" type="image/svg+xml" href="/multitrack/icon.svg"/>

    <x-vite-tags entrypoint="app/Multitrack/multitrack.entrypoint.css"/>
</head>
<body class="font-sans text-zinc-700 antialiased selection:bg-lane-video/40">

<!-- Hero -->
<header class="relative overflow-hidden">
    <div class="pointer-events-none absolute inset-0 -z-0">
        <div class="absolute -top-40 left-1/2 h-[36rem] w-[60rem] -translate-x-1/2 rounded-full bg-lane-app/15 blur-3xl"></div>
        <div class="absolute top-40 -left-40 h-80 w-80 rounded-full bg-lane-audio/10 blur-3xl"></div>
        <div class="absolute top-60 -right-40 h-96 w-96 rounded-full bg-lane-video/10 blur-3xl"></div>
    </div>

    <nav class="relative mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-6">
        <a href="#" class="flex min-w-0 items-center gap-3 font-semibold text-zinc-900">
            <img src="/multitrack/icon.svg" alt="" class="size-9 shrink-0"/>
            Multitrack Recorder
        </a>
        <a href="{{ $downloadUrl }}" class="shrink-0 rounded-full bg-zinc-900/5 px-4 py-2 text-sm font-medium text-zinc-900 ring-1 ring-zinc-900/10 transition hover:bg-zinc-900/10">
            Download
        </a>
    </nav>

    <div class="relative mx-auto max-w-4xl px-6 pt-16 pb-16 text-center sm:pt-24">
        <h1 class="text-5xl font-bold tracking-tight text-balance text-zinc-900 sm:text-7xl">
            We'll fix it in post
        </h1>

        <p class="mx-auto mt-6 max-w-2xl text-lg text-pretty text-zinc-600 sm:text-xl">
            <strong class="font-semibold text-zinc-900">Multitrack Recorder</strong> saves every microphone, screen, app, and webcam to its own file, so you can edit each one afterwards.
            No more clipped mic or notification ding ruining the take, and no video glitch forcing you to redo everything.
        </p>
    </div>

    <!-- Screenshot -->
    <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
        <img
            src="/multitrack/multitrack-2.png"
            alt="Multitrack Recorder in light mode, with a RuneLite game window and a microphone as separate lanes"
            width="2224"
            height="962"
            class="mx-auto w-full rounded-xl shadow-2xl shadow-zinc-900/25 ring-1 ring-zinc-900/10"
        />
    </div>

    <div class="relative mx-auto max-w-4xl px-6 pt-12 pb-8 text-center">
        <div class="flex flex-col items-center justify-center gap-4 sm:flex-row">
            <a href="{{ $downloadUrl }}" class="inline-flex items-center gap-2 rounded-full bg-zinc-900 px-7 py-3.5 font-semibold text-white shadow-lg shadow-lane-app/20 transition hover:scale-[1.03] hover:bg-zinc-700">
                <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.37 12.6c-.02-2.3 1.88-3.4 1.97-3.46-1.07-1.57-2.74-1.78-3.33-1.8-1.42-.15-2.77.83-3.49.83-.72 0-1.83-.81-3.01-.79-1.55.02-2.98.9-3.78 2.29-1.61 2.8-.41 6.94 1.16 9.21.77 1.11 1.68 2.36 2.88 2.31 1.16-.05 1.59-.75 2.99-.75 1.39 0 1.79.75 3.01.72 1.24-.02 2.03-1.13 2.79-2.25.88-1.29 1.24-2.53 1.26-2.6-.03-.01-2.42-.93-2.45-3.71ZM14.08 5.84c.64-.77 1.07-1.85.95-2.92-.92.04-2.03.61-2.69 1.38-.59.68-1.11 1.78-.97 2.83 1.02.08 2.07-.52 2.71-1.29Z"/></svg>
                Download for Mac
            </a>
        </div>
        <p class="mt-4 text-sm text-zinc-500">Free to use · macOS 14.4 or newer · Apple Silicon</p>
    </div>
</header>

<main>
    <!-- Sources -->
    <section class="mx-auto max-w-6xl px-6 py-16 sm:py-24">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold tracking-tight text-zinc-900 sm:text-4xl">Record anything</h2>
        </div>

        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div :foreach="$sources as $source" class="relative overflow-hidden rounded-2xl bg-zinc-50 p-6 ring-1 ring-zinc-900/10">
                <div class="absolute inset-y-0 left-0 w-1.5" :class="$source['color']"></div>
                <h3 class="font-semibold text-zinc-900">{{ $source['label'] }}</h3>
                <p class="mt-1 text-zinc-600">{{ $source['text'] }}</p>
            </div>
        </div>
    </section>

    <!-- Session folder -->
    <section class="mx-auto grid max-w-6xl items-center gap-12 px-6 py-16 sm:py-24 lg:grid-cols-2">
        <div>
            <h2 class="text-3xl font-bold tracking-tight text-zinc-900 sm:text-4xl">One folder per session.<br/>One file per source.<br/>All synced together.</h2>
            <p class="mt-6 text-lg text-zinc-600">
                Press record and every source gets its own file: lossless FLAC for audio, hardware-encoded HEVC for video.
                They all cover exactly the same span of time, so they open side by side in any DAW or video editor, already aligned.
            </p>
        </div>

        <div class="min-w-0 rounded-2xl bg-zinc-100 p-2 shadow-xl ring-1 ring-zinc-900/10">
            <div class="flex items-center gap-2 px-3 py-2">
                <span class="size-3 shrink-0 rounded-full bg-[#ff5f57]"></span>
                <span class="size-3 shrink-0 rounded-full bg-[#febc2e]"></span>
                <span class="size-3 shrink-0 rounded-full bg-[#28c840]"></span>
                <span class="ml-3 min-w-0 truncate font-mono text-xs text-zinc-500">~/Movies/Multitrack/2026-11-13 14-02-11 – Work</span>
            </div>
            <ul class="space-y-1 rounded-xl bg-white p-3 font-mono text-sm">
                <li :foreach="$files as $file" class="flex items-center gap-3 rounded-lg px-3 py-2 hover:bg-zinc-900/5">
                    <span class="size-2.5 shrink-0 rounded-sm" :class="$file['color']"></span>
                    <span class="min-w-0 truncate text-zinc-700">{{ $file['name'] }}</span>
                </li>
            </ul>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="mx-auto max-w-6xl scroll-mt-12 px-6 py-16 sm:py-24">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold tracking-tight text-zinc-900 sm:text-4xl">Built by creators, for creators</h2>
        </div>

        <div class="mt-12 grid gap-x-10 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
            <div :foreach="$features as $feature">
                <h3 class="text-lg font-semibold text-zinc-900">{{ $feature['title'] }}</h3>
                <p class="mt-2 text-zinc-600">{{ $feature['text'] }}</p>
            </div>
        </div>
    </section>

    <!-- Pricing: the app links straight to #buy -->
    <section id="buy" class="mx-auto max-w-4xl scroll-mt-8 px-6 py-16 sm:py-24">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold tracking-tight text-zinc-900 sm:text-4xl">No subscription required</h2>
            <p class="mt-6 text-lg text-pretty text-zinc-600">
                Start for free. When you need more tracks, buy Pro once and it's yours to keep.
                No monthly fees, no renewals, and every 1.x update included.
            </p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-2">
            <div class="flex flex-col rounded-3xl bg-zinc-50 p-6 ring-1 ring-zinc-900/10 sm:p-8">
                <h3 class="text-xl font-semibold text-zinc-900">Starter</h3>
                <p class="mt-1 text-zinc-600">Everything you need for a simple recording.</p>
                <p class="mt-6 flex items-baseline gap-2">
                    <span class="text-4xl font-bold tracking-tight text-zinc-900 sm:text-5xl">Free forever</span>
                </p>
                <div class="mt-auto pt-6">
                    <ul class="space-y-3">
                        <li class="flex gap-3"><span class="text-lane-audio">●</span> 2 audio tracks</li>
                        <li class="flex gap-3"><span class="text-lane-video">●</span> 1 video track</li>
                        <li class="flex gap-3"><span class="text-lane-app">●</span> 1 scene</li>
                    </ul>
                    <a href="{{ $downloadUrl }}" class="mt-8 block rounded-full py-3 text-center font-medium text-zinc-900 ring-1 ring-zinc-900/10 transition hover:bg-zinc-900/5">
                        Download
                    </a>
                </div>
            </div>

            <div class="relative rounded-3xl bg-gradient-to-b from-lane-app/15 to-white p-6 ring-1 ring-lane-app/40 sm:p-8">
                <div class="flex items-center justify-between gap-4">
                    <h3 class="text-xl font-semibold text-zinc-900">Pro</h3>
                    <span class="rounded-full bg-lane-app/15 px-3 py-1 text-xs font-semibold tracking-wide text-lane-app uppercase">Buy once</span>
                </div>
                <p class="mt-1 text-zinc-600">For when one mic isn't enough.</p>
                <p class="mt-6 flex items-baseline gap-2">
                    <span class="text-4xl font-bold tracking-tight text-zinc-900 sm:text-5xl">{{ $config->priceLabel }}</span>
                    <span class="text-zinc-500">once</span>
                </p>
                <ul class="mt-6 space-y-3">
                    <li class="flex gap-3"><span class="text-lane-audio">●</span> Unlimited audio tracks</li>
                    <li class="flex gap-3"><span class="text-lane-video">●</span> Unlimited video tracks</li>
                    <li class="flex gap-3"><span class="text-lane-app">●</span> Unlimited scenes</li>
                    <li class="flex gap-3"><span class="text-zinc-900">●</span> One-time purchase, no subscription</li>
                    <li class="flex gap-3"><span class="text-zinc-900">●</span> All 1.x updates included</li>
                    <li class="flex gap-3"><span class="text-zinc-900">●</span> Try it free for 14 days</li>
                </ul>
                <button
                    :if="$config->paddleClientToken && $config->checkoutPriceId"
                    type="button"
                    data-paddle-checkout
                    :data-paddle-token="$config->paddleClientToken"
                    :data-paddle-price="$config->checkoutPriceId"
                    :data-paddle-sandbox="$config->isPaddleSandbox ? 'true' : 'false'"
                    class="mt-8 block w-full cursor-pointer rounded-full bg-zinc-900 py-3 text-center font-semibold text-white transition hover:bg-zinc-700"
                >
                    Buy a license
                </button>
                <p :else class="mt-8 rounded-full bg-zinc-900/5 py-3 text-center font-medium text-zinc-600">
                    Licenses go on sale soon
                </p>
                <a href="{{ $downloadUrl }}" class="mt-3 block rounded-full py-3 text-center font-medium text-zinc-900 ring-1 ring-zinc-900/10 transition hover:bg-zinc-900/5">
                    Download and start a 14-day trial
                </a>
            </div>
        </div>

        <div class="mx-auto mt-12 grid max-w-3xl gap-8 text-sm text-zinc-600 sm:grid-cols-3">
            <div>
                <h3 class="font-semibold text-zinc-900">Yours to keep</h3>
                <p class="mt-2">Pay once and get every 1.x update, on up to 3 Macs. Your license keeps working in 1.x forever. Version 2 will be a paid upgrade.</p>
            </div>
            <div>
                <h3 class="font-semibold text-zinc-900">Activating</h3>
                <p class="mt-2">In the app, choose <em>Enter License Key…</em> in the app menu, or go to Settings (⌘,) ▸ License. Lost your key? <a :href="uri([CustomerController::class, 'index'])" class="text-zinc-900 underline">Find it here</a>.</p>
            </div>
            <div>
                <h3 class="font-semibold text-zinc-900">Private</h3>
                <p class="mt-2">Activating sends only your license key, a one-way hash of your Mac's hardware id, and the app and macOS versions. No account, and no tracking in the app.</p>
            </div>
        </div>
    </section>
</main>

<footer class="border-t border-zinc-200">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-6 py-8 text-sm text-zinc-500 sm:flex-row">
        <p>Multitrack Recorder, made by <a href="/" class="text-zinc-700 hover:text-zinc-900">Brent Roose</a></p>
        <nav class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2">
            <a href="/multitrack/terms" class="hover:text-zinc-900">Terms</a>
            <a href="/multitrack/privacy" class="hover:text-zinc-900">Privacy</a>
            <a href="/multitrack/refunds" class="hover:text-zinc-900">Refunds</a>
            <a href="/multitrack/license" class="hover:text-zinc-900">Your license</a>
            <a href="{{ $releasesUrl }}" class="hover:text-zinc-900">Releases on GitHub</a>
        </nav>
    </div>
</footer>

<script :if="$config->paddleClientToken && $config->checkoutPriceId" src="https://cdn.paddle.com/paddle/v2/paddle.js"></script>
<script :if="$config->paddleClientToken && $config->checkoutPriceId">
    document.querySelectorAll('[data-paddle-checkout]').forEach((button) => {
        if (button.dataset.paddleSandbox === 'true') {
            Paddle.Environment.set('sandbox');
        }

        Paddle.Initialize({ token: button.dataset.paddleToken });

        button.addEventListener('click', () => {
            Paddle.Checkout.open({ items: [{ priceId: button.dataset.paddlePrice, quantity: 1 }] });
        });
    });
</script>
</body>
</html>
