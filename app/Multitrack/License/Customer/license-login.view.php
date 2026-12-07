<?php
/**
 * @var string $token
 * @var bool $isValid
 */

use App\Multitrack\License\Customer\CustomerController;

use function Tempest\Router\uri;

?>

<x-multitrack-page title="Log in">
    <div class="mx-auto max-w-md rounded-3xl bg-zinc-50 p-8 text-center ring-1 ring-zinc-900/10">
        <div :if="$isValid">
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Manage your Macs</h1>
            <p class="mt-3 text-zinc-600">Continue to see your licenses and the Macs they're active on.</p>

            <form method="post" :action="uri([CustomerController::class, 'login'], token: $token)">
                <button type="submit" class="mt-6 block w-full cursor-pointer rounded-full bg-zinc-900 py-3 text-center font-semibold text-white transition hover:bg-zinc-700">
                    Continue
                </button>
            </form>
        </div>
        <div :else>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900">This link no longer works</h1>
            <p class="mt-3 text-zinc-600">Login links work once, for 30 minutes. Request a new one and try again.</p>

            <a :href="uri([CustomerController::class, 'index'])" class="mt-6 block rounded-full bg-zinc-900 py-3 text-center font-semibold text-white transition hover:bg-zinc-700">
                Request a new link
            </a>
        </div>
    </div>
</x-multitrack-page>
