# Multitrack Recorder: license server specification

This document is self-contained: it's the brief for building the license
server. The macOS app (Multitrack Recorder) is already built and talks to
this server exactly as described here. Anything marked **must** is something
the app relies on; get it wrong and licenses silently fail in the app.

## 1. What the server does

Multitrack Recorder is a paid macOS app (free version + "Pro"). Payments go
through **Paddle Billing** (merchant of record: Paddle handles VAT, invoices,
refunds). Paddle has no license keys, so this server:

1. Creates a **license key** when someone buys (Paddle webhook), stores it,
   and emails it to the buyer.
2. Lets the app **activate** a key on a Mac (max **3 Macs** per key) and hands
   out a **signed license token** (Ed25519) that the app verifies offline.
3. **Refreshes** tokens now and then (catches refunds), and eventually issues
   **permanent** tokens that never need the server again.
4. Hands out **14-day trials** (once per Mac per major version).
5. **Revokes** licenses when Paddle reports a refund or chargeback.
6. Offers a small **customer page**: "find my license key" and "manage my
   Macs" (deactivate), via email links.

Pricing model: a license is bought **per major version** ("Multitrack
Recorder 1"); every 1.x update is included, no renewals. Version 2 will be a
new Paddle product (with an upgrade discount); a 1.x license keeps working in
1.x forever.

It's hosted on **stitcher.io** (PHP, Tempest); see
[`WEBSITE-BRIEF.md`](WEBSITE-BRIEF.md). Anything with HTTPS, a database and
Ed25519 would work, but the contract below must hold.

## 2. The license token

The app accepts a token only if all of this holds.

### Format

```
token = base64url(payload_json_bytes) + "." + base64url(signature)
```

- base64url **without padding** (RFC 4648 §5, no `=`), both parts.
- `signature` = Ed25519 signature (64 bytes) over **exactly the decoded
  payload bytes**. The app verifies over the bytes it decodes, so JSON field
  order and whitespace don't matter, as long as you sign the bytes you encode.
- The app ignores unknown payload fields.

### Payload

```json
{
  "v": 1,
  "kid": "prod-2026-1",
  "license_id": "lic_8f3k2…",
  "activation_id": "act_q93m1…",
  "machine": "9f86d081884c7d659a2feaa0c55ad015a3bf4f1b2b0b822cd15d6c15b0f00a08",
  "plan": "pro",
  "features": ["unlimited_tracks", "scenes", "track_names", "appearance"],
  "issued_at": 1800000000,
  "refresh_before": 1802592000,
  "expires_at": null,
  "majors": [1]
}
```

| Field | Type | Rules |
|---|---|---|
| `v` | int | **must** be `1`. |
| `kid` | string | Id of the signing key. The app has a built-in list of trusted `kid` → public key. |
| `license_id` | string | Your license id (opaque to the app; shown nowhere). |
| `activation_id` | string | Your activation id; the app sends the token back for refresh/deactivate, so you can find the activation through it. |
| `machine` | string | **must** be exactly the `machine` value the app sent when activating / starting the trial (64 hex chars, a hash of the Mac's hardware id). The app rejects tokens for another machine. |
| `plan` | string | `"pro"` for bought licenses, `"trial"` for trials (the app shows "Pro trial: N days left" for `"trial"`). |
| `features` | string[] | Which Pro features this unlocks. Today: `unlimited_tracks`, `scenes`, `track_names`, `appearance`; a Pro license or trial gets all four. (`high_fps` was dropped: 60 fps is free. The test vector below still contains it, which is fine: the app ignores names it doesn't know.) Unknown names are ignored by the app, so new features can be added server-side. |
| `issued_at` | int | Unix seconds, now. |
| `refresh_before` | int or null | Unix seconds. The app asks for a fresh token after this (and at most daily); it keeps working for a **14-day grace period** after it, then Pro switches off until a refresh succeeds. **`null` = permanent token**, never refreshed. |
| `expires_at` | int or null | Hard end. `null` for bought licenses; `issued_at + 14 days` for trials. |
| `majors` | int[] | Major app versions this unlocks, e.g. `[1]`. The app checks its own major version is in the list. |

### Issuing rules

- `refresh_before` = now + **30 days**. Exception: once the license was bought
  more than **`PERMANENT_AFTER_DAYS` = 60** days ago (past Paddle's refund
  window plus margin) and isn't revoked, issue `refresh_before: null`, a
  permanent token. "You buy it, you have it": the app keeps working even if
  this server disappears one day.
- Trials: `refresh_before: null`, `expires_at: now + 14 days`.
- Never issue a token for a major version the license doesn't include (see
  `wrong_version` below); the app would reject it anyway.

### Signing keys

- Generate an **Ed25519** keypair per environment. The private key lives only
  in the server's secrets (never in git, never logged).
- **Production**: a new key with a `kid` like `prod-2026-1`. Send the
  **public key (32 bytes, hex)** and its `kid` to the app project; it gets
  compiled into the app. Keep old public keys valid when rotating (the app
  can trust several `kid`s).
- **Staging** (Paddle sandbox): sign with the **dev key** below, `kid: "dev"`.
  Local (developer) builds of the app trust the dev key; distributed builds
  don't. So staging tokens work in local builds only, which is what we want.

Dev key (committed in the app's repo on purpose; only trusted by local builds):

```
kid:            dev
seed (private): 20e4aa702a53ff60f66269688fa2fcd4233859edaa80bf629e031940c6394ab6
public key:     bbdfcd4116ee16b8056a59550b0a24b3ee1710c3f6bc1d421c437e30df405e4e
```

The 32-byte seed is the standard Ed25519 private key seed (as in RFC 8032,
libsodium's `crypto_sign_seed_keypair`, Node's raw PKCS#8 seed, etc.).

### Test vector (must match)

Signing these payload bytes (exactly this string, UTF-8, no trailing
newline) with the dev key:

```
{"v":1,"kid":"dev","license_id":"lic_test","activation_id":"act_test","machine":"9f86d081884c7d659a2feaa0c55ad015a3bf4f1b2b0b822cd15d6c15b0f00a08","plan":"pro","features":["unlimited_tracks","high_fps","scenes"],"issued_at":1800000000,"refresh_before":1802592000,"expires_at":null,"majors":[1]}
```

gives exactly this token (Ed25519 is deterministic):

```
eyJ2IjoxLCJraWQiOiJkZXYiLCJsaWNlbnNlX2lkIjoibGljX3Rlc3QiLCJhY3RpdmF0aW9uX2lkIjoiYWN0X3Rlc3QiLCJtYWNoaW5lIjoiOWY4NmQwODE4ODRjN2Q2NTlhMmZlYWEwYzU1YWQwMTVhM2JmNGYxYjJiMGI4MjJjZDE1ZDZjMTViMGYwMGEwOCIsInBsYW4iOiJwcm8iLCJmZWF0dXJlcyI6WyJ1bmxpbWl0ZWRfdHJhY2tzIiwiaGlnaF9mcHMiLCJzY2VuZXMiXSwiaXNzdWVkX2F0IjoxODAwMDAwMDAwLCJyZWZyZXNoX2JlZm9yZSI6MTgwMjU5MjAwMCwiZXhwaXJlc19hdCI6bnVsbCwibWFqb3JzIjpbMV19.AmBoL2MUX4jVghLDcR-0yQh04HbI0GySKy85hbOFeUES1IwKqb6PVyq--XvLNcruytS_OTxsDM0XW9SG7UavDA
```

Put this in a unit test of your signer. (The app has the same vector in
its tests.)

## 3. The API the app calls

Base URL: whatever you deploy, e.g. `https://license.example.com`. The app
calls `POST {base}/v1/{call}` with a JSON body
(`Content-Type: application/json`), over HTTPS, 15 s timeout, no auth
header, no cookies.

### Responses (the app relies on this exactly)

| Response | Meaning to the app |
|---|---|
| **HTTP 200** + `{"token": "..."}` | Success (`deactivate`: 200 + `{}`). **Exactly 200**, not 201/204. |
| **HTTP 4xx** (not 408/429) + `{"code": "...", "message": "..."}` | **A final answer.** `message` is shown to the user **verbatim**, so write it as a full, friendly English sentence. On `refresh`, a final 4xx makes the app **switch Pro off immediately** and forget the token. |
| HTTP 408, 429, 5xx, timeouts, garbage | "Try again later." The app keeps its current token (grace period) and retries the next day. |

So: **never answer a refresh with a 4xx because of your own trouble**
(database down, Paddle API slow): use 5xx/503. Only answer 4xx when the
license really is gone (refunded, revoked, deactivated).

### `POST /v1/activate`

Body: `{"key": "XXXX-XXXX-XXXX-XXXX", "machine": "<64 hex>", "app_version": "1.2.0"}`

1. Normalize the key (section 5). Unknown → `404 invalid_key`.
2. License revoked → `403 revoked` (message says why, e.g. refunded).
3. App major (from `app_version`; `0.x` counts as major `1`) not in the
   license's majors → `403 wrong_version`. **Don't** create an activation.
4. An activation for this license + `machine` already exists → reuse it (same
   `activation_id`; reinstalling doesn't use up a Mac). Otherwise, if the
   license already has 3 activations → `403 activation_limit`; else create one.
5. `200 {"token": ...}`.

### `POST /v1/refresh`

Body: `{"token": "<a token you issued>"}`

1. Verify the signature with your own keys (any `kid` you've used). Invalid →
   `401 invalid_token`. **Do accept tokens past `refresh_before`, and even
   past the 14-day grace period:** a Mac that was offline for a month must be
   able to come back.
2. Find the activation by `activation_id`. Gone (deactivated, e.g. from the
   customer page) → `404 activation_not_found`.
3. License revoked → `403 revoked`.
4. `200 {"token": ...}`: a fresh token for the same activation (`machine`
   from the activation). Update the activation's `last_seen_at`.

### `POST /v1/deactivate`

Body: `{"token": "..."}`

Verify the signature (expired is fine), delete the activation, `200 {}`.
Already gone → `404 activation_not_found` (the app then removes the license
locally as well).

### `POST /v1/trial`

Body: `{"machine": "<64 hex>", "app_version": "1.2.0"}`

Once per `machine` **per major version** (so 1.x users can try 2.0 later).
Already used → `403 trial_used`. Otherwise record it and return a token with
`plan: "trial"`, all features, `majors: [<that major>]`,
`refresh_before: null`, `expires_at: now + 14 days`. Use `trial_<id>` for
`license_id` / `activation_id`.

### Error codes and messages

Suggested texts (shown as-is in the app; adjust the URLs):

| HTTP | `code` | `message` |
|---|---|---|
| 400 | `invalid_request` | Something went wrong sending the request. Please update the app and try again. |
| 401 | `invalid_token` | This license couldn't be verified. Enter your license key again. |
| 403 | `activation_limit` | This license is already active on 3 Macs. Deactivate one of them (in the app's License settings, or at https://…/manage), then try again. |
| 403 | `revoked` | This license was refunded, so it no longer works. Questions? Contact support@… |
| 403 | `wrong_version` | This license is for Multitrack Recorder 1. This is version 2: upgrade your license at https://… |
| 403 | `trial_used` | The free trial was already used on this Mac. |
| 404 | `invalid_key` | This license key doesn't exist. Check for typos, or find your key at https://…/find |
| 404 | `activation_not_found` | This Mac's activation was removed. Enter your license key again to activate it. |
| 429 | `rate_limited` | Too many attempts. Please wait a minute and try again. |

## 4. Paddle integration

Use **Paddle Billing** (not Paddle Classic), with a **sandbox** environment
for staging and the live environment for production.

### Catalog

- Product **"Multitrack Recorder 1"**, one-time price. Server config maps
  Paddle `price_id` (or `product_id`) → `majors`, e.g. `{"pri_…": [1]}`. Items
  whose price isn't mapped are ignored.
- Later: "Multitrack Recorder 2" plus an upgrade price or discount for 1.x
  owners → mapped to `[2]`.

### Checkout

A "Buy" page on the website using **Paddle.js** (overlay or inline checkout).
The app's "Buy a License" button just opens that page's URL. Nothing is
passed from the app.

### Webhooks

Verify every webhook's **`Paddle-Signature`** header (HMAC-SHA256 with the
notification destination's secret; check Paddle's docs for the exact scheme)
and reject unsigned or stale ones. Make handling **idempotent** (Paddle
retries): key everything on Paddle's ids.

- **`transaction.completed`**: for each item with a mapped price: create
  **one license per unit** (quantity 3 → 3 keys), storing the transaction id,
  customer id, customer email, majors and purchase time. Then email the
  key(s) to the customer. The webhook has a `customer_id`; fetch the email
  from Paddle's API if it isn't in the payload.
- **`adjustment.created` / `adjustment.updated`**: when `action` is `refund`
  or `chargeback` and the adjustment is **approved**, and it covers the item
  in full: **revoke** that item's license(s) (reason: "refunded" /
  "chargeback"). The app notices at its next refresh. Partial refunds: log
  them, don't revoke.

Check event names and payload fields against Paddle's current docs; the ones
above are what the design assumes.

## 5. License keys

- Format: `XXXX-XXXX-XXXX-XXXX`, **16 characters of Crockford base32**
  (`0-9 A-Z` without `I L O U`), so 80 random bits from a secure RNG.
- Normalize input before lookup: trim, uppercase, remove spaces and dashes,
  map `O`→`0` and `I`/`L`→`1`. Store the normalized form (unique index).

## 6. Email and the customer page

Use a transactional email service (Postmark, Resend, …).

- **After purchase:** the key(s), how to activate (in the app: Settings ▸
  License, or "Enter License Key…" in the app menu), a download link, and a
  link to the customer page.
- **Customer page:**
  - *Find my license:* enter an email address → email with all keys for it.
    Always answer "if we have licenses for this address, we've sent them", so
    the form doesn't reveal who's a customer.
  - *Manage my Macs:* via a one-time login link by email (valid ~30 min): list
    licenses with their activations (app version, activated, last seen) and a
    **Deactivate** button per Mac.

## 7. Data

Any database. Roughly:

- `licenses`: id, key (normalized, unique), majors, paddle_transaction_id,
  paddle_item_id, paddle_customer_id, email, created_at, revoked_at,
  revoked_reason.
- `activations`: id, license_id, machine, app_version, created_at,
  last_seen_at; unique (license_id, machine).
- `trials`: machine, major, created_at; unique (machine, major).
- `login_links`: token hash, email, expires_at, used_at.
- Processed webhook event ids (idempotency).

`machine` is already a one-way hash; nothing else personal comes from the
app.

## 8. Operations

- HTTPS only. No CORS needed (the app isn't a browser); the customer page is
  normal server-rendered pages or same-origin.
- Rate limits: `activate` and `trial` about 10 per minute per IP; the
  customer page's email forms too.
- Two deployments: **staging** (Paddle sandbox, dev signing key) and
  **production** (live Paddle, production key).
- Logs: don't log full license keys or tokens.

## 9. What to hand back to the app project

1. Base URLs: staging and production (the `{base}` above).
2. The production public key (32 bytes, hex) and its `kid`.
3. The URL of the Buy page, and of the customer page (find key / manage Macs).
4. Confirmation that the test vector in section 2 passes in your tests.
5. The final error messages (section 3), if you changed them.
6. What a refund actually looks like in the sandbox (which webhook events
   arrive), so the app project can test the full refund flow.
