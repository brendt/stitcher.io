<?php
/**
 * @var string $supportEmail
 * @var int $refundDays
 * @var string $updated
 */
?>

<x-multitrack-legal title="Terms and Conditions" :updated="$updated">
    <p>
        These terms apply to Multitrack Recorder, a macOS app made by <strong>Brent Roose</strong> ("I", "me"), and to buying a Multitrack Recorder Pro license.
        By downloading the app or buying a license, you agree to them.
    </p>

    <h2>Buying through Paddle</h2>
    <p>
        Orders are processed by <a href="https://www.paddle.com">Paddle.com</a>, who is the Merchant of Record for all orders.
        Paddle handles payment, taxes, invoices and refunds, and provides customer service for payment questions.
        When you buy, <a href="https://www.paddle.com/legal/buyer-terms">Paddle's Buyer Terms</a> apply to the purchase as well.
    </p>

    <h2>The free version and the trial</h2>
    <p>
        The free version of Multitrack Recorder may be used without a license, for as long as you like.
        Each Mac can start a free 14-day trial of Pro once per major version of the app. After the trial, the app switches back to the free version.
    </p>

    <h2>Your license</h2>
    <ul>
        <li>A license is a one-time purchase for one major version of the app, for example Multitrack Recorder 1. Every update within that major version (1.x) is included.</li>
        <li>One license can be active on up to 3 Macs at the same time. You can deactivate a Mac in the app, or on <a href="/multitrack/license">your license page</a>, to use the license on another one.</li>
        <li>Your license keeps working in the major version you bought it for, with no renewals and no subscription. A future major version (such as 2.0) may be a paid upgrade.</li>
        <li>A license is for your own use or your organization's. Please don't share, sell or publish your license key, or work around the license checks.</li>
    </ul>

    <h2>Activating</h2>
    <p>
        Activating a license, and checking it now and then, connects to stitcher.io. What's sent is described in the <a href="/multitrack/privacy">Privacy Policy</a>.
        Sixty days after purchase, licenses no longer need to check in at all.
    </p>

    <h2>Refunds</h2>
    <p>
        You can get a full refund within {{ $refundDays }} days of your purchase. See the <a href="/multitrack/refunds">Refund Policy</a>.
        When an order is refunded or charged back, its license stops working.
    </p>

    <h2>No warranty</h2>
    <p>
        Multitrack Recorder is provided "as is". I work hard to make it reliable, but I can't guarantee it's free of bugs, or that it will capture every recording perfectly.
        Keep important recordings backed up. To the extent the law allows, I'm not liable for lost data or indirect damages, and my total liability is limited to the amount you paid for your license.
        Nothing in these terms limits rights you have under consumer law that can't be limited.
    </p>

    <h2>Changes</h2>
    <p>
        I may update these terms, for example when the app changes. The date at the top shows the latest version.
        Changes don't take away a license you already bought.
    </p>

    <h2>Contact</h2>
    <p>Questions? Mail <a :href="'mailto:' . $supportEmail">{{ $supportEmail }}</a>.</p>
</x-multitrack-legal>
