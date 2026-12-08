# Brief: Multitrack Recorder on stitcher.io

For the agent working on **stitcher.io** (PHP, built with
[Tempest](https://tempestphp.com)). Hand this over together with
[`LICENSING-SERVER.md`](LICENSING-SERVER.md). That file is the **exact
contract** the macOS app already implements: token format, API, error
codes, test vector. If this brief and that file disagree, the spec wins.
Ask before changing anything it marks as **must**.

## What it's for

Multitrack Recorder is a macOS app that records several sources at once
(microphones, audio interfaces, system and per-app audio, screens, windows,
webcams), each to its own synchronized file. It has a free version and
**Pro**, a one-time purchase per major version: every 1.x update is
included, and a license works on up to 3 Macs. There's also a 14-day trial.

Payments go through **Paddle Billing**. Paddle is the merchant of record, so
it handles VAT, invoices and refunds. Paddle has no license keys, so
stitcher.io issues and checks them. The app is already built: it can enter a
key, start a trial, verify tokens offline and show a paywall. The only missing
pieces are this site and the Paddle setup.

## Scope

### 1. Product page: `https://stitcher.io/multitrack`

- What the app does, a screenshot or two (ask Brent), and system
  requirements: macOS 14.4 or later.
- **Download** button:
  `https://github.com/brendt/multitrack-recorder/releases/latest/download/Multitrack-Recorder.dmg`
- **Free vs Pro** table:

  | | Free | Pro |
  |---|---|---|
  | Audio tracks per scene | 2 | Unlimited |
  | Video tracks per scene | 1 | Unlimited |
  | Scenes | 1 | Unlimited |
  | Track names (used as file names) | – | ✓ |
  | Light and dark mode | Light only | ✓ |
  | All sources, 30/60 fps, sync, crash-safe files, meters and previews, auto-updates | ✓ | ✓ |

  Fine print: a track is one recorded file. A mono mic is 1 audio track, each
  enabled channel of an interface is 1, and a display with system audio is 1
  video + 1 audio.
- A **`#buy` section** (an element with `id="buy"`). The app links straight to
  `https://stitcher.io/multitrack#buy` from its "Free Version" label and its
  "Buy a License" button, so this anchor **must** exist. It holds the
  price and a Buy button that opens **Paddle.js** checkout (overlay). Nothing
  is passed from the app. The price isn't decided yet; make it a config value.
- What you get: pay once, every 1.x update, 3 Macs, and the license keeps
  working in 1.x forever. Version 2 will be a paid upgrade.
- **Privacy note:** activating sends only the license key, a one-way hash of
  the Mac's hardware id, the app version and the macOS version. No account, no
  tracking in the app.
- How to activate: in the app, app menu ▸ *Enter License Key…*, or Settings
  (⌘,) ▸ License.

### 2. License API (spec §3)

Proposed base URL: **`https://stitcher.io/multitrack/api`**. The app calls
`POST {base}/v1/activate`, `/v1/refresh`, `/v1/deactivate`, `/v1/trial`
with a JSON body and no auth, cookies or CSRF token. Confirm the base URL with
Brent: it gets compiled into the app.

Things that are easy to get wrong in a PHP framework:

- **No CSRF, session or redirect middleware on these routes or the
  webhook.** If the site protects POST routes, exempt these. The app
  can't follow a redirect to a login page or a trailing-slash URL.
- Always answer **JSON**, including errors: `{"code": "...", "message": "..."}`.
  Never return an HTML error page with a 4xx status. The app treats a 4xx as
  final and shows `message` to the user verbatim. Your own failures (database
  down, exceptions) **must** be 5xx, never 4xx: a 4xx on `/refresh` turns off
  Pro for a paying customer.
- Success is **200** with `{"token": "..."}` (deactivate: `{}`).
- App versions `0.x` count as major version **1** (spec §3, activate step 3).

### 3. Tokens: Ed25519 with PHP's sodium extension

Spec §2 defines the format: `base64url(payload) . "." . base64url(signature)`,
without padding, signed over exactly the encoded JSON bytes.

```php
$keypair = sodium_crypto_sign_seed_keypair($seed);          // 32-byte seed
$secret  = sodium_crypto_sign_secretkey($keypair);
$json    = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
$sig     = sodium_crypto_sign_detached($json, $secret);
$b64     = fn (string $b) => sodium_bin2base64($b, SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING);
$token   = $b64($json) . 'portable-ascii' . $b64($sig);
```

- Include `refresh_before` and `expires_at` as `null` when they don't apply,
  `features` and `majors` as JSON **lists**, and the timestamps as integers.
- `features` for Pro and trials: `["unlimited_tracks", "scenes", "track_names", "appearance"]`.
  The spec's test vector still has the old `high_fps`; keep the vector exactly
  as it is. The app ignores feature names it doesn't know.
- **Write a test that reproduces the spec's test vector byte for byte** (the
  dev seed is in spec §2). If it matches, the app will accept your tokens.
- Two signing keys: **dev** (`kid: "dev"`, the committed seed, for local and
  staging) and **production** (new, kept only in the server's secrets, a `kid`
  like `prod-2026-1`). Send Brent the production public key in hex, plus its
  `kid`.
- Issuing rules (spec §2): `refresh_before` = now + 30 days. Once the license
  is older than 60 days, `refresh_before` is `null` (a permanent token).
  Trials: `refresh_before` `null` and `expires_at` = now + 14 days.

### 4. Paddle (spec §4)

- Product **"Multitrack Recorder 1"** with a one-time price, in the sandbox and
  live. A config map from `price_id` to majors, e.g. `{"pri_…": [1]}`.
- Webhook endpoint, e.g. `POST /multitrack/paddle/webhook`:
  - Verify the **`Paddle-Signature`** header against the **raw** request body
    (read it before any JSON parsing or input normalization). It's
    `ts=…;h1=…`, HMAC-SHA256 of `"{ts}:{raw body}"`. Check Paddle's docs, and
    reject old timestamps.
  - `transaction.completed`: create one license per unit, then email the key(s).
  - `adjustment.created` / `adjustment.updated`: an approved full refund or
    chargeback revokes the license.
  - Make it idempotent: store processed event ids, because Paddle retries.

### 5. Keys, email, customer page (spec §5–6)

- Keys are `XXXX-XXXX-XXXX-XXXX` in Crockford base32 from `random_bytes`.
  Normalize input before lookup.
- Purchase email: the key, how to activate, the download link and the customer
  page link. Use whatever mailer stitcher.io already has.
- Customer page, e.g. `https://stitcher.io/multitrack/license`:
  - **Find my key:** enter an email address and get the key(s) by email. The
    answer is always the same, whether or not the address is a customer.
  - **Manage my Macs:** a one-time login link by email, valid about 30 minutes.
    It lists activations (app version, activated, last seen) with a
    Deactivate button for each.

### 6. Data and operations (spec §7–8)

- Tables: `licenses`, `activations` (unique on license + machine), `trials`
  (unique on machine + major), `login_links`, `paddle_events`. Use Tempest
  migrations.
- Rate limits: `activate`, `trial` and the email forms at about 10 per minute
  per IP. Answer with 429 and the JSON error.
- Never log full keys or tokens.
- **Staging:** Paddle sandbox and the dev key. Local builds of the app trust
  the dev key, so Brent can test against it with
  `MTR_LICENSE_SERVER=<staging base> scripts/app.sh`. Production: live Paddle
  and the production key.
- The error texts in spec §3 are shown in the app as-is. Fill in the real
  URLs, and a support email address.

## Hand back to Brent

1. Staging and production API base URLs.
2. Production `kid` and public key (32 bytes, hex).
3. Customer page URL. The Buy URL is fixed: `https://stitcher.io/multitrack#buy`.
4. Confirmation that the test vector passes.
5. The final error messages.
6. Which webhooks a sandbox purchase and a sandbox refund actually send.

## Out of scope

The app itself, Sparkle updates (they already come from GitHub releases), and
prices (Brent decides; keep them configurable).
