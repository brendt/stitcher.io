<?php
/**
 * @var \App\Multitrack\License\Models\License[] $licenses
 * @var bool $afterPurchase
 * @var string $downloadUrl
 * @var string $customerPageUrl
 */
?>
<div style="font-family: -apple-system, BlinkMacSystemFont, 'Helvetica Neue', Arial, sans-serif; color: #27272a; line-height: 1.6; max-width: 560px">
    <p :if="$afterPurchase">Thanks for buying Multitrack Recorder Pro!</p>
    <p :if="$afterPurchase && count($licenses) === 1">Here's your license key:</p>
    <p :elseif="$afterPurchase">Here are your license keys, one per license:</p>
    <p :else>You asked for your Multitrack Recorder license keys. Here they are:</p>

    <div :foreach="$licenses as $license" style="margin: 12px 0; padding: 12px 16px; border-radius: 8px; background-color: #f4f4f5">
        <strong style="font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 18px; font-weight: bold; letter-spacing: 1px">{{ $license->formattedKey }}</strong>
        <div style="font-size: 13px; color: #71717a">
            For Multitrack Recorder {{ implode(' and ', $license->majorVersions()) }}<span :if="$license->isRevoked">, no longer valid ({{ $license->revokedReason ?? 'revoked' }})</span>
        </div>
    </div>

    <p><strong>How to activate:</strong> open Multitrack Recorder, choose <em>Enter License Key…</em> in the app menu, or go to Settings (⌘,) ▸ License, and paste your key. A license works on up to 3 Macs.</p>

    <p>Don't have the app yet? <a :href="$downloadUrl">Download Multitrack Recorder</a>.</p>

    <p>Lost your key, or want to free up a Mac? Go to <a :href="$customerPageUrl">your license page</a>.</p>

    <p>Enjoy!<br/>Brent</p>
</div>
