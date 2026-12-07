<?php
/**
 * @var string $email
 * @var array<int, array{license: \App\Multitrack\License\Models\License, activations: \App\Multitrack\License\Models\Activation[]}> $licenses
 * @var string|null $message
 */

use App\Multitrack\License\Customer\CustomerController;
use App\Multitrack\License\LicenseService;

use function Tempest\Router\uri;

?>

<x-multitrack-page title="Your Macs">
    <div class="flex flex-wrap items-baseline justify-between gap-4">
        <h1 class="text-4xl font-bold tracking-tight text-zinc-900">Your Macs</h1>
        <form method="post" :action="uri([CustomerController::class, 'logout'])">
            <button type="submit" class="cursor-pointer text-sm text-zinc-500 hover:text-zinc-900">Log out</button>
        </form>
    </div>
    <p class="mt-4 text-zinc-600">Licenses for <strong class="font-semibold text-zinc-900">{{ $email }}</strong>. Each license works on up to {{ LicenseService::MAX_ACTIVATIONS }} Macs.</p>

    <div :if="$message" class="mt-8 rounded-2xl bg-lane-video/10 px-5 py-4 text-zinc-900 ring-1 ring-lane-video/30">
        {{ $message }}
    </div>

    <div class="mt-8 space-y-6">
        <section :foreach="$licenses as $item" class="rounded-3xl bg-zinc-50 p-6 ring-1 ring-zinc-900/10 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <span class="font-mono text-lg font-semibold tracking-wide text-zinc-900">{{ $item['license']->formattedKey }}</span>
                <span :if="$item['license']->isRevoked" class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold tracking-wide text-red-800 uppercase">No longer valid</span>
                <span :else class="rounded-full bg-zinc-900/5 px-3 py-1 text-xs font-medium text-zinc-600">
                    {{ count($item['activations']) }} of {{ LicenseService::MAX_ACTIVATIONS }} Macs
                </span>
            </div>
            <p class="mt-1 text-sm text-zinc-500">Multitrack Recorder {{ implode(' and ', $item['license']->majorVersions()) }}, bought {{ $item['license']->createdAt->format('MMMM d, yyyy') }}</p>

            <p :if="$item['activations'] === []" class="mt-6 text-zinc-600">Not active on any Mac.</p>
            <ul :else class="mt-6 divide-y divide-zinc-900/10">
                <li :foreach="$item['activations'] as $activation" class="flex flex-wrap items-center justify-between gap-4 py-4 first:pt-0 last:pb-0">
                    <div>
                        <p class="font-medium text-zinc-900">Mac <span class="font-mono text-sm text-zinc-500">{{ substr($activation->machine, 0, 8) }}</span></p>
                        <p class="text-sm text-zinc-500">
                            App {{ $activation->appVersion }} · activated {{ $activation->createdAt->format('MMM d, yyyy') }} · last seen {{ $activation->lastSeenAt->format('MMM d, yyyy') }}
                        </p>
                    </div>
                    <form method="post" :action="uri([CustomerController::class, 'deactivate'], activationId: $activation->publicId)">
                        <button type="submit" class="cursor-pointer rounded-full px-4 py-2 text-sm font-medium text-zinc-900 ring-1 ring-zinc-900/15 transition hover:bg-zinc-900/5">
                            Deactivate
                        </button>
                    </form>
                </li>
            </ul>
        </section>
    </div>
</x-multitrack-page>
