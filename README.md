# NTTDATAPAY Laravel Plugin (OTSv2 / ORDER_API)

Laravel integration for the AtomTech/NTTDATA Payment Gateway, targeting the
**OTSv2 ORDER_API** flow (AES-256-GCM request/response encryption, OAuth2
Bearer token, AtomCheckout hosted popup).

## Flow

1. `GET /pay` — `PayController::index()` requests an OAuth access token, then
   calls the Order API to get an `orderId` (surfaced to the view/JS as
   `atomTokenId`). The page renders with that token already available and a
   **Pay Now** button that opens the Checkout popup directly — no second click.
2. The hosted checkout page handles card entry and redirects/posts back to
   `POST /response`.
3. `PayController::response()` decrypts the callback payload and renders the
   transaction result.

Both views include a **Show/Hide JSON** toggle (`atompay.blade.php` for the
request payload, `atompay-response.blade.php` for the decrypted response) for
debugging.

## Class layout

| Class | Responsibility |
|---|---|
| `app/Services/AtomPay/AtomGcmCryptoService.php` | AES-256-GCM encrypt/decrypt (base64 key, random 12-byte IV, 16-byte tag) |
| `app/Services/AtomPay/AtomOAuthService.php` | `POST {oauthUrl}?merchId=...` with Basic Auth, normalizes to `{success, access_token, ...}` |
| `app/Services/AtomPay/AtomPayService.php` | Builds the `payInstrument` order payload, encrypts it, calls the Order API, decrypts the response, returns `orderId` |
| `app/Services/AtomPay/AtomResponseService.php` | Decrypts the async callback payload, normalizes `statusCode`/`merchTxnId`/`merchTxnDate`/`bankTxnId` |
| `app/Http/Controllers/PayController.php` | `index()`/`response()` actions wiring the services above to the views |
| `config/atompay.php` | Maps `ATOMPAY_*` env vars to config keys used throughout |


## Environment (`.env`)

All keys are consumed via `config/atompay.php`. Never commit real values —
`.env` is git-ignored; copy `.env.example` and fill in real UAT/production
credentials provided by AtomTech/NTTDATA.

| Key | Purpose |
|---|---|
| `ATOMPAY_MERCH_ID` | Merchant Id |
| `ATOMPAY_CLIENT_SECRET` | OAuth client secret (Basic Auth with merchant id) |
| `ATOMPAY_PRODUCT` | Product code used in the order payload |
| `ATOMPAY_OAUTH_URL` | OAuth token endpoint |
| `ATOMPAY_ORDER_URL` | Order API endpoint |
| `ATOMPAY_REQ_ENC_KEY` | Base64 AES-256-GCM key for encrypting the order request |
| `ATOMPAY_RESP_ENC_KEY` | Base64 AES-256-GCM key for decrypting the gateway response |
| `ATOMPAY_CUST_EMAIL` / `ATOMPAY_CUST_MOBILE` / `ATOMPAY_CUST_ACC_NO` | Demo customer details sent in the order payload |
| `ATOMPAY_RETURN_URL` | URL AtomTech redirects/posts the response to |
| `ATOMPAY_TXN_CURRENCY` | Defaults to `INR` |
| `ATOMPAY_DEFAULT_AMOUNT` | Defaults to `10.00` |
| `ATOMPAY_UDF1` … `ATOMPAY_UDF5` | Optional merchant-defined fields |
| `ATOMPAY_CACERT_PATH` | CA bundle path, relative to `storage/app/`, defaults to `atompay/cacert.pem` |

## Routes

| Method | URI | Action |
|---|---|---|
| GET | `/pay` | `PayController@index` |
| POST | `/response` | `PayController@response` |

## Running locally

```bash
composer install
cp .env.example .env
php artisan key:generate
# fill in ATOMPAY_* values in .env, and place cacert.pem at
# storage/app/atompay/cacert.pem
php artisan serve
```

Visit `http://127.0.0.1:8000/pay`.

## Tests

```bash
vendor/bin/phpunit
```

- `tests/Unit/AtomGcmCryptoServiceTest.php` — encrypt/decrypt round-trip, key-length validation, wrong-key rejection.
- `tests/Unit/AtomOAuthServiceTest.php` — success, URL/header construction, HTTP-error, bad-JSON, and missing-token cases against a local mock server.
- `tests/Feature/PayControllerTest.php` — controller/route-level coverage with the services faked, asserting no secret/exception-message leakage on failure.
