<?php
/**
 * @var string|null $message
 * @var string|null $error
 * @var string $supportEmail
 */

use App\Multitrack\License\Customer\CustomerController;

use function Tempest\Router\uri;

?>

<x-multitrack-page title="Your license">
    <h1 class="text-4xl font-bold tracking-tight text-zinc-900">Your license</h1>
    <p class="mt-4 text-lg text-zinc-600">
        Find your license keys, or see which Macs your licenses are active on.
    </p>

    <div :if="$message" class="mt-8 rounded-2xl bg-lane-video/10 px-5 py-4 text-zinc-900 ring-1 ring-lane-video/30">
        {{ $message }}
    </div>
    <div :if="$error" class="mt-8 rounded-2xl bg-red-50 px-5 py-4 text-red-900 ring-1 ring-red-200">
        {{ $error }}
    </div>

    <div class="mt-10 grid gap-6 md:grid-cols-2">
        <form method="post" :action="uri([CustomerController::class, 'find'])" class="flex flex-col rounded-3xl bg-zinc-50 p-8 ring-1 ring-zinc-900/10">
            <h2 class="text-xl font-semibold text-zinc-900">Find my license key</h2>
            <p class="mt-2 text-zinc-600">Enter the email address you bought with, and we'll email you all your keys.</p>

            <label for="find-email" class="mt-6 text-sm font-medium text-zinc-900">Email address</label>
            <input id="find-email" type="email" name="email" required autocomplete="email" class="mt-2 rounded-xl bg-white px-4 py-2.5 ring-1 ring-zinc-900/15 outline-none focus:ring-2 focus:ring-lane-video"/>

            <button type="submit" class="mt-6 block w-full cursor-pointer rounded-full bg-zinc-900 py-3 text-center font-semibold text-white transition hover:bg-zinc-700">
                Email my keys
            </button>
        </form>

        <form method="post" :action="uri([CustomerController::class, 'requestLoginLink'])" class="flex flex-col rounded-3xl bg-zinc-50 p-8 ring-1 ring-zinc-900/10">
            <h2 class="text-xl font-semibold text-zinc-900">Manage my Macs</h2>
            <p class="mt-2 text-zinc-600">A license works on 3 Macs. We'll email you a login link to see them and deactivate the ones you no longer use.</p>

            <label for="login-email" class="mt-6 text-sm font-medium text-zinc-900">Email address</label>
            <input id="login-email" type="email" name="email" required autocomplete="email" class="mt-2 rounded-xl bg-white px-4 py-2.5 ring-1 ring-zinc-900/15 outline-none focus:ring-2 focus:ring-lane-video"/>

            <button type="submit" class="mt-6 block w-full cursor-pointer rounded-full bg-zinc-900 py-3 text-center font-semibold text-white transition hover:bg-zinc-700">
                Email me a login link
            </button>
        </form>
    </div>

    <p class="mt-10 text-sm text-zinc-500">
        You can also deactivate a Mac from the app itself, in Settings (⌘,) ▸ License.
        Questions? Mail <a :href="'mailto:' . $supportEmail" class="text-zinc-700 underline hover:text-zinc-900">{{ $supportEmail }}</a>.
    </p>
</x-multitrack-page>
