<?php
/**
 * @var string $downloadUrl
 */

$sources = [
    ['label' => 'Microphones', 'text' => 'Built-in, USB or the one in your webcam.', 'color' => 'bg-lane-audio'],
    ['label' => 'Audio interfaces', 'text' => 'Every input its own file, or pair inputs into stereo.', 'color' => 'bg-lane-audio'],
    ['label' => 'System audio', 'text' => 'The full mix of everything your Mac plays.', 'color' => 'bg-lane-audio'],
    ['label' => 'Per-app audio', 'text' => 'Spotify, Chrome and Discord, each on their own track.', 'color' => 'bg-lane-app'],
    ['label' => 'Displays & windows', 'text' => 'A whole screen, one app, or a single window.', 'color' => 'bg-lane-video'],
    ['label' => 'Webcams', 'text' => 'Hardware HEVC, at the camera\'s own resolution.', 'color' => 'bg-lane-video'],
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
        'text' => 'FLAC at 24-bit, at your device\'s own sample rate. No processing, no resampling: just the raw signal. Or WAV, if you prefer.',
    ],
    [
        'title' => 'Scenes',
        'text' => 'Save a setup per use case: "Podcast", "Gaming", "Work". Pick one, press ⌘R, and you\'re recording.',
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
    <meta property="og:image" content="/multitrack/multitrack-1.png"/>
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

    <nav class="relative mx-auto flex max-w-6xl items-center justify-between px-6 py-6">
        <a href="#" class="flex items-center gap-3 font-semibold text-zinc-900">
            <img src="/multitrack/icon.svg" alt="" class="size-9"/>
            Multitrack Recorder
        </a>
        <a href="{{ $downloadUrl }}" class="rounded-full bg-zinc-900/5 px-4 py-2 text-sm font-medium text-zinc-900 ring-1 ring-zinc-900/10 transition hover:bg-zinc-900/10">
            Download
        </a>
    </nav>

    <div class="relative mx-auto max-w-4xl px-6 pt-16 pb-12 text-center sm:pt-24">
        <img src="/multitrack/icon.svg" alt="Multitrack Recorder icon" class="mx-auto size-28 drop-shadow-2xl sm:size-36"/>

        <p class="mt-8 inline-flex items-center gap-2 rounded-full bg-zinc-900/5 px-3 py-1 text-xs font-medium tracking-wide text-zinc-600 uppercase ring-1 ring-zinc-900/10">
            <span class="size-2 rounded-full bg-rec animate-blink"></span>
            For macOS
        </p>

        <h1 class="mt-6 text-5xl font-bold tracking-tight text-balance text-zinc-900 sm:text-7xl">
            Record everything.<br/>
            <span class="bg-gradient-to-r from-lane-audio via-lane-app to-lane-video bg-clip-text text-transparent">Every source its own track.</span>
        </h1>

        <p class="mx-auto mt-6 max-w-2xl text-lg text-pretty text-zinc-600 sm:text-xl">
            Microphones, audio interfaces, your screen, webcams, system audio and individual apps, recorded at once.
            Each into its own file, perfectly in sync, ready for your editor.
        </p>

        <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
            <a href="{{ $downloadUrl }}" class="inline-flex items-center gap-2 rounded-full bg-zinc-900 px-7 py-3.5 font-semibold text-white shadow-lg shadow-lane-app/20 transition hover:scale-[1.03] hover:bg-zinc-700">
                <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.37 12.6c-.02-2.3 1.88-3.4 1.97-3.46-1.07-1.57-2.74-1.78-3.33-1.8-1.42-.15-2.77.83-3.49.83-.72 0-1.83-.81-3.01-.79-1.55.02-2.98.9-3.78 2.29-1.61 2.8-.41 6.94 1.16 9.21.77 1.11 1.68 2.36 2.88 2.31 1.16-.05 1.59-.75 2.99-.75 1.39 0 1.79.75 3.01.72 1.24-.02 2.03-1.13 2.79-2.25.88-1.29 1.24-2.53 1.26-2.6-.03-.01-2.42-.93-2.45-3.71ZM14.08 5.84c.64-.77 1.07-1.85.95-2.92-.92.04-2.03.61-2.69 1.38-.59.68-1.11 1.78-.97 2.83 1.02.08 2.07-.52 2.71-1.29Z"/></svg>
                Download for Mac
            </a>
            <a href="#features" class="rounded-full px-6 py-3.5 font-medium text-zinc-700 ring-1 ring-zinc-900/10 transition hover:bg-zinc-900/5 hover:text-zinc-900">
                See what it does
            </a>
        </div>
        <p class="mt-4 text-sm text-zinc-500">Free to use · macOS 14.4 or newer · Apple Silicon</p>
    </div>

    <!-- Screenshot -->
    <div class="relative mx-auto max-w-6xl px-4 pb-20 sm:px-6">
        <img
            src="/multitrack/multitrack-1.png"
            alt="Multitrack Recorder in light mode, with a RuneLite game window and a microphone as separate lanes"
            width="2224"
            height="962"
            class="mx-auto w-full"
        />
    </div>
</header>

<main>
    <!-- The problem -->
    <section class="mx-auto max-w-3xl px-6 py-20 text-center">
        <h2 class="text-3xl font-bold tracking-tight text-balance text-zinc-900 sm:text-4xl">
            One recording, baked together, is impossible to fix.
        </h2>
        <p class="mt-6 text-lg text-pretty text-zinc-600">
            Your game is too loud. Your guest's mic clipped for a minute. A notification sound went off mid-sentence.
            When everything is mixed into one file, there's nothing you can do about it.
            Multitrack Recorder keeps every source apart, so you decide in the edit, not while recording.
        </p>
    </section>

    <!-- Sources -->
    <section class="mx-auto max-w-6xl px-6 py-12">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-semibold tracking-wider text-lane-audio uppercase">Sources</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-zinc-900 sm:text-4xl">Everything your Mac can hear and see</h2>
        </div>

        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div :foreach="$sources as $i => $source" class="relative overflow-hidden rounded-2xl bg-zinc-50 p-6 ring-1 ring-zinc-900/10">
                <div class="absolute inset-y-0 left-0 w-1.5" :class="$source['color']"></div>
                <h3 class="font-semibold text-zinc-900">{{ $source['label'] }}</h3>
                <p class="mt-1 text-zinc-600">{{ $source['text'] }}</p>
                <div class="mt-5 h-2 overflow-hidden rounded-full bg-zinc-900/5">
                    <div
                        class="h-full origin-left rounded-full animate-meter"
                        :class="$source['color']"
                        style="animation-delay: -{{ $i * 0.45 }}s; animation-duration: {{ 1.1 + ($i % 3) * 0.3 }}s;"
                    ></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Session folder -->
    <section class="mx-auto grid max-w-6xl items-center gap-12 px-6 py-24 lg:grid-cols-2">
        <div>
            <p class="text-sm font-semibold tracking-wider text-lane-video uppercase">The result</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-zinc-900 sm:text-4xl">One folder per session.<br/>One file per source.</h2>
            <p class="mt-6 text-lg text-zinc-600">
                Press record and every source gets its own file: lossless FLAC for audio, hardware-encoded HEVC for video.
                They all cover exactly the same span of time, so they open side by side in any DAW or video editor, already aligned.
            </p>
            <p class="mt-4 text-lg text-zinc-600">
                Sources that start late or go quiet are padded with silence, so nothing ever drifts out of place.
            </p>
        </div>

        <div class="rounded-2xl bg-zinc-100 p-2 shadow-xl ring-1 ring-zinc-900/10">
            <div class="flex items-center gap-2 px-3 py-2">
                <span class="size-3 rounded-full bg-[#ff5f57]"></span>
                <span class="size-3 rounded-full bg-[#febc2e]"></span>
                <span class="size-3 rounded-full bg-[#28c840]"></span>
                <span class="ml-3 truncate font-mono text-xs text-zinc-500">~/Movies/Multitrack/2026-11-13 14-02-11 – Work</span>
            </div>
            <ul class="space-y-1 rounded-xl bg-white p-3 font-mono text-sm">
                <li :foreach="$files as $file" class="flex items-center gap-3 rounded-lg px-3 py-2 hover:bg-zinc-900/5">
                    <span class="size-2.5 shrink-0 rounded-sm" :class="$file['color']"></span>
                    <span class="truncate text-zinc-700">{{ $file['name'] }}</span>
                </li>
            </ul>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="mx-auto max-w-6xl scroll-mt-12 px-6 py-12">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-semibold tracking-wider text-lane-app uppercase">Built for creators</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-zinc-900 sm:text-4xl">Podcasts, streams, tutorials and screencasts</h2>
        </div>

        <div class="mt-14 grid gap-x-10 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
            <div :foreach="$features as $feature">
                <h3 class="text-lg font-semibold text-zinc-900">{{ $feature['title'] }}</h3>
                <p class="mt-2 text-zinc-600">{{ $feature['text'] }}</p>
            </div>
        </div>
    </section>

    <!-- Dark mode screenshot -->
    <section class="mx-auto max-w-6xl px-4 py-24 sm:px-6">
        <div class="mx-auto mb-12 max-w-2xl text-center">
            <h2 class="text-3xl font-bold tracking-tight text-zinc-900 sm:text-4xl">Feels right at home on your Mac</h2>
            <p class="mt-4 text-lg text-zinc-600">
                A native app with scenes on the left and your sources as lanes on the right, like tracks in a DAW.
                Live previews and level meters show what's coming in, before you hit record. In light mode and dark mode.
            </p>
        </div>
        <img
            src="/multitrack/multitrack-2.png"
            alt="Multitrack Recorder in dark mode, recording a display with system audio, the RustRover window with its audio, and a microphone as separate lanes"
            width="2224"
            height="1498"
            loading="lazy"
            class="mx-auto w-full"
        />
    </section>

    <!-- Pricing -->
    <section class="mx-auto max-w-4xl px-6 py-12">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold tracking-tight text-zinc-900 sm:text-4xl">Start for free</h2>
            <p class="mt-4 text-lg text-zinc-600">Need more tracks? Pro is a one-time purchase: you buy it, you keep it. Every 1.x update included.</p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-2">
            <div class="rounded-3xl bg-zinc-50 p-8 ring-1 ring-zinc-900/10">
                <h3 class="text-xl font-semibold text-zinc-900">Free</h3>
                <p class="mt-1 text-zinc-600">Everything you need for a simple recording.</p>
                <ul class="mt-6 space-y-3">
                    <li class="flex gap-3"><span class="text-lane-audio">●</span> 2 audio tracks</li>
                    <li class="flex gap-3"><span class="text-lane-video">●</span> 1 video track at 30 fps</li>
                    <li class="flex gap-3"><span class="text-lane-app">●</span> 1 scene</li>
                </ul>
                <a href="{{ $downloadUrl }}" class="mt-8 block rounded-full py-3 text-center font-medium text-zinc-900 ring-1 ring-zinc-900/10 transition hover:bg-zinc-900/5">
                    Download
                </a>
            </div>

            <div class="relative rounded-3xl bg-gradient-to-b from-lane-app/15 to-white p-8 ring-1 ring-lane-app/40">
                <h3 class="text-xl font-semibold text-zinc-900">Pro</h3>
                <p class="mt-1 text-zinc-600">For when one mic isn't enough.</p>
                <ul class="mt-6 space-y-3">
                    <li class="flex gap-3"><span class="text-lane-audio">●</span> Unlimited audio tracks</li>
                    <li class="flex gap-3"><span class="text-lane-video">●</span> Unlimited video tracks at 60 fps</li>
                    <li class="flex gap-3"><span class="text-lane-app">●</span> Unlimited scenes</li>
                    <li class="flex gap-3"><span class="text-zinc-900">●</span> Try it free for 14 days</li>
                </ul>
                <a href="{{ $downloadUrl }}" class="mt-8 block rounded-full bg-zinc-900 py-3 text-center font-semibold text-white transition hover:bg-zinc-700">
                    Download and start a trial
                </a>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="mx-auto max-w-3xl px-6 py-28 text-center">
        <img src="/multitrack/icon.svg" alt="" class="mx-auto size-20"/>
        <h2 class="mt-6 text-4xl font-bold tracking-tight text-zinc-900 sm:text-5xl">Stop mixing. Start recording.</h2>
        <a href="{{ $downloadUrl }}" class="mt-10 inline-flex items-center gap-2 rounded-full bg-zinc-900 px-7 py-3.5 font-semibold text-white transition hover:scale-[1.03] hover:bg-zinc-700">
            Download for Mac
        </a>
        <p class="mt-4 text-sm text-zinc-500">Requires macOS 14.4 or newer on Apple Silicon</p>
    </section>
</main>

<footer class="border-t border-zinc-200">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-6 py-8 text-sm text-zinc-500 sm:flex-row">
        <p>Multitrack Recorder, made by <a href="/" class="text-zinc-700 hover:text-zinc-900">Brent Roose</a></p>
        <a href="{{ $downloadUrl }}" class="hover:text-zinc-900">Releases on GitHub</a>
    </div>
</footer>

</body>
</html>
