<?php
/**
 * @var string $supportEmail
 * @var int $refundDays
 * @var string $updated
 */
?>

<x-multitrack-legal title="Refund Policy" :updated="$updated">
    <p>
        Not happy with Multitrack Recorder Pro? You can get a <strong>full refund within {{ $refundDays }} days</strong> of your purchase, no questions asked.
        You can try Pro for free for 14 days before buying, too.
    </p>

    <h2>How to ask for a refund</h2>
    <p>
        Orders are processed by <a href="https://www.paddle.com">Paddle</a>, the Merchant of Record, who handles refunds.
        Use the link in your Paddle receipt email, or mail <a :href="'mailto:' . $supportEmail">{{ $supportEmail }}</a> with the email address you bought with, and I'll take care of it.
    </p>

    <h2>What happens after a refund</h2>
    <p>
        The refunded license stops working: the app switches back to the free version the next time it checks the license.
        The free version keeps working, and your recordings stay where they are.
    </p>

    <h2>After {{ $refundDays }} days</h2>
    <p>
        After {{ $refundDays }} days, purchases are generally not refundable, except where the law requires it.
        If something's wrong, mail me anyway: I'd rather fix the problem.
    </p>
</x-multitrack-legal>
