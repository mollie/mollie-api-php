# Request signing

When you register an Ed25519 public key on an API key or access token, Mollie requires every live-mode request made with it to carry an `X-Client-Signature` and an `X-Client-Signed-At` header. See the [Mollie request signing documentation](https://docs.mollie.com/reference/request-signing).

Request signing is opt-in. Give the client your private key and it signs every live-mode request:

```php
$mollie = new \Mollie\Api\MollieApiClient();
$mollie->setAccessToken('access_...');
$mollie->setRequestSigningKey(file_get_contents('/path/to/ed25519_private.pem'));
```

Create the key pair with OpenSSL:

```bash
openssl genpkey -algorithm Ed25519 -out ed25519_private.pem
openssl pkey -in ed25519_private.pem -pubout -out ed25519_public.pem
```

The client signs after every request middleware has run, so the signature covers the exact method, path, query string, `Idempotency-Key` and body that are sent. Test-mode requests are not signed, because Mollie never requires signatures in test mode.

Signing needs the `sodium` PHP extension. Keep your server clock accurate: Mollie rejects signatures more than five minutes away from its own time.

To stop signing, call `$mollie->clearRequestSigningKey()`.
