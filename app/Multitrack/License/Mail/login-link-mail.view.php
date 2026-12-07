<?php
/**
 * @var string $url
 * @var int $validForMinutes
 */
?>
<div style="font-family: -apple-system, BlinkMacSystemFont, 'Helvetica Neue', Arial, sans-serif; color: #27272a; line-height: 1.6; max-width: 560px">
    <p>Use this link to see the Macs your Multitrack Recorder licenses are active on, and to deactivate them:</p>

    <p><a :href="$url" style="display: inline-block; padding: 10px 20px; border-radius: 999px; background-color: #18181b; color: #ffffff; text-decoration: none; font-weight: 600">Manage my Macs</a></p>

    <p style="font-size: 13px; color: #71717a">The link works once, for {{ $validForMinutes }} minutes. Didn't ask for it? Then you can ignore this email.</p>
</div>
