<?php
/**
 * @var string $title
 * @var string $updated
 */
?>

<x-multitrack-page :title="$title">
    <article class="max-w-2xl text-zinc-700 [&_a]:text-zinc-900 [&_a]:underline [&_h2]:mt-10 [&_h2]:text-xl [&_h2]:font-semibold [&_h2]:text-zinc-900 [&_li]:mt-1.5 [&_p]:mt-4 [&_strong]:font-semibold [&_strong]:text-zinc-900 [&_ul]:mt-4 [&_ul]:list-disc [&_ul]:pl-6">
        <h1 class="text-4xl font-bold tracking-tight text-zinc-900">{{ $title }}</h1>
        <p class="text-sm text-zinc-500">Last updated {{ $updated }}</p>

        <x-slot/>
    </article>
</x-multitrack-page>
