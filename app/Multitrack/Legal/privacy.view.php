<?php
/**
 * @var string $supportEmail
 * @var string $updated
 */
?>

<x-multitrack-legal title="Privacy Policy" :updated="$updated">
    <p>
        Multitrack Recorder is made by <strong>Brent Roose</strong>. This policy explains what data the app and the stitcher.io website collect, and why.
        In short: as little as possible. There's no account, and no tracking or analytics in the app.
    </p>

    <h2>Your recordings</h2>
    <p>Everything you record stays on your Mac. Recordings are never uploaded anywhere.</p>

    <h2>Activating a license or starting a trial</h2>
    <p>When you activate a license, start a trial, or when the app checks its license now and then, it sends:</p>
    <ul>
        <li>your license key (not for trials);</li>
        <li>a one-way hash of your Mac's hardware id. It identifies a Mac within the license system, but can't be turned back into the hardware id;</li>
        <li>the version of the app, and of macOS.</li>
    </ul>
    <p>
        For each activation I keep the hardware hash, the app version, and when it was activated and last checked in, so a license can be limited to 3 Macs, and so you can see and deactivate your Macs.
        For trials I keep the hardware hash, the major version and the start date, so each Mac gets one trial per major version.
        To limit abuse, the number of requests per IP address is counted for a minute; the address is stored as a one-way hash and removed shortly after.
    </p>

    <h2>Buying a license</h2>
    <p>
        Payments are handled by <a href="https://www.paddle.com">Paddle</a>, the Merchant of Record for all orders. Your payment details go to Paddle, never to me.
        Paddle shares your email address and its order ids with me, which I store with your license, so I can email you your key and help you find it later.
        Paddle's handling of your data is described in <a href="https://www.paddle.com/legal/privacy">Paddle's privacy notice</a>.
    </p>

    <h2>Emails</h2>
    <p>
        I only email you what's needed for your license: your license key after a purchase, and the keys or login links you ask for on <a href="/multitrack/license">your license page</a>.
        Login links are stored as a one-way hash and expire after 30 minutes. No newsletters or marketing, unless you sign up for them separately.
    </p>

    <h2>The website</h2>
    <p>
        Like most websites, stitcher.io's server logs each page visit, including the page, your IP address and your browser's user agent. These logs are used for visitor statistics and to keep the site running.
        The license page uses a session cookie to keep you logged in after using a login link. Buying opens Paddle's checkout, which is subject to Paddle's privacy notice.
    </p>

    <h2>Updates</h2>
    <p>The app checks for updates on GitHub, where new versions are published. Those requests go to GitHub and are subject to <a href="https://docs.github.com/site-policy/privacy-policies/github-general-privacy-statement">GitHub's privacy statement</a>.</p>

    <h2>How long data is kept, and your rights</h2>
    <p>
        License data is kept for as long as the license exists, so it keeps working. You can ask for a copy of your data, or to have it corrected or deleted, by mailing <a :href="'mailto:' . $supportEmail">{{ $supportEmail }}</a>.
        Deleting your data also deletes your license.
    </p>

    <h2>Changes</h2>
    <p>If this policy changes, the date at the top changes with it.</p>
</x-multitrack-legal>
