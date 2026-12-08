<?php
/**
 * @var string $title
 */

use App\Multitrack\MultitrackController;

?>

<!doctype html>
<html lang="en" class="bg-white">
<head>
    <title>{{ $title }} · Multitrack Recorder</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="robots" content="noindex"/>
    <meta name="theme-color" content="#ffffff"/>
    <link rel="icon" type="image/svg+xml" href="/multitrack/icon.svg"/>

    <x-vite-tags entrypoint="app/Multitrack/multitrack.entrypoint.css"/>
</head>
<body class="flex min-h-dvh flex-col font-sans text-zinc-700 antialiased selection:bg-lane-video/40">

<nav class="mx-auto flex w-full max-w-3xl items-center justify-between gap-4 px-6 py-6">
    <a href="/multitrack" class="flex min-w-0 items-center gap-3 font-semibold text-zinc-900">
        <img src="/multitrack/icon.svg" alt="" class="size-9 shrink-0"/>
        Multitrack Recorder
    </a>
    <a :href="MultitrackController::DOWNLOAD_URL" class="shrink-0 rounded-full bg-zinc-900/5 px-4 py-2 text-sm font-medium text-zinc-900 ring-1 ring-zinc-900/10 transition hover:bg-zinc-900/10">
        Download
    </a>
</nav>

<main class="mx-auto w-full max-w-3xl flex-1 px-6 pt-8 pb-16">
    <x-slot/>
</main>

<footer class="border-t border-zinc-200">
    <div class="mx-auto flex max-w-3xl flex-col items-center justify-between gap-4 px-6 py-8 text-sm text-zinc-500 sm:flex-row">
        <p>Multitrack Recorder, made by <a href="/" class="text-zinc-700 hover:text-zinc-900">Brent Roose</a></p>
        <nav class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2">
            <a href="/multitrack/terms" class="hover:text-zinc-900">Terms</a>
            <a href="/multitrack/privacy" class="hover:text-zinc-900">Privacy</a>
            <a href="/multitrack/refunds" class="hover:text-zinc-900">Refunds</a>
            <a href="/multitrack/license" class="hover:text-zinc-900">Your license</a>
            <a href="/multitrack" class="hover:text-zinc-900">Back to Multitrack Recorder</a>
        </nav>
    </div>
</footer>

</body>
</html>
