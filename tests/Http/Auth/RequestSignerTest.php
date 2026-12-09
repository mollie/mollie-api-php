<?php

namespace Tests\Http\Auth;

use DateTimeImmutable;
use Mollie\Api\Exceptions\LogicException;
use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\Auth\RequestSigner;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\DynamicGetRequest;
use Mollie\Api\Http\Requests\DynamicPostRequest;
use Nyholm\Psr7\Request;
use PHPUnit\Framework\TestCase;

/**
 * Expected signatures were produced by Mollie's documented Node.js reference
 * implementation (https://docs.mollie.com/reference/request-signing), signing
 * with the RFC 8032 section 7.1 "test 1" key, not by this SDK.
 */
class RequestSignerTest extends TestCase
{
    private const SEED_HEX = '9d61b19deffd5a60ba844af492ec2cc44449c5697b326919703bac031cae7f60';

    private const PUBLIC_KEY_HEX = 'd75a980182b10ab7d54bfed3c964073a0ee172f3daa62325af021a68f707511a';

    private const SIGNED_AT = '2026-10-13T10:30:00.123Z';

    private const POST_SIGNATURE = 'bZdWzTBKoFVyfNmsCx0qUnzl2nA03ExKHoQoRuDdq7lk64aT0uBzjDNnwBPfn6HTSM9ouRLVxd47DiBnoD2kCA==';

    private const GET_SIGNATURE = 'dhSrqULK7P66ELLsCgdpZj0WwfgndC6pIvzKjNCH2CKGPPSHc8BWGenRzpZKgMUsiGfkn4PrlXxtdYqqDodPCg==';

    private const POST_BODY = '{"amount":{"currency":"EUR","value":"10.00"},"description":"Order #12345"}';

    private const IDEMPOTENCY_KEY = 'f2b4b1d0-6c1e-4b9a-9d3f-2b8f0c5e7a11';

    /** @test */
    public function it_signs_a_post_request_like_the_reference_implementation(): void
    {
        $headers = $this->signer()->headersFor(new Request(
            'POST',
            'https://api.mollie.com/v2/payments',
            ['Idempotency-Key' => self::IDEMPOTENCY_KEY],
            self::POST_BODY
        ));

        $this->assertSame([
            'X-Client-Signature' => self::POST_SIGNATURE,
            'X-Client-Signed-At' => self::SIGNED_AT,
        ], $headers);
    }

    /** @test */
    public function it_sorts_and_encodes_the_query_and_hashes_an_empty_body(): void
    {
        $headers = $this->signer()->headersFor(new Request(
            'GET',
            'https://api.mollie.com/v2/business-accounts/accounts?sort=desc&limit=5&from=ba_x&iban=NL55+MLLE+0000+0000+01'
        ));

        $this->assertSame(self::GET_SIGNATURE, $headers['X-Client-Signature']);
    }

    /** @test */
    public function the_client_signs_live_requests_after_the_payload_and_idempotency_key_are_final(): void
    {
        $client = new MockMollieClient([
            DynamicPostRequest::class => MockResponse::created('payment'),
        ]);
        $client->setRequestSigningKey($this->signer());
        $client->setIdempotencyKey(self::IDEMPOTENCY_KEY);

        $client->send(new DynamicPostRequest('payments', [
            'amount' => ['currency' => 'EUR', 'value' => '10.00'],
            'description' => 'Order #12345',
        ]));

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $psr = $pendingRequest->createPsrRequest();

            return (string) $psr->getBody() === self::POST_BODY
                && $psr->getHeaderLine('X-Client-Signature') === self::POST_SIGNATURE
                && $psr->getHeaderLine('X-Client-Signed-At') === self::SIGNED_AT;
        });
    }

    /** @test */
    public function the_signature_verifies_against_the_public_key(): void
    {
        $headers = $this->signer()->headersFor(new Request('GET', 'https://api.mollie.com/v2/balances?limit=1'));

        $payload = "get\n/v2/balances\nlimit=1\n".self::SIGNED_AT."\n\n".hash('sha256', '');

        $this->assertTrue(sodium_crypto_sign_verify_detached(
            base64_decode($headers['X-Client-Signature']),
            $payload,
            hex2bin(self::PUBLIC_KEY_HEX)
        ));
    }

    /** @test */
    public function test_mode_requests_are_signed_too(): void
    {
        $client = new MockMollieClient([
            DynamicGetRequest::class => MockResponse::ok('balance'),
        ]);
        $client->setRequestSigningKey($this->signer());

        $client->send((new DynamicGetRequest('balances/bal_123'))->test(true));

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $psr = $pendingRequest->createPsrRequest();

            $this->assertSame('testmode=true', $psr->getUri()->getQuery());
            $this->assertSame(self::SIGNED_AT, $psr->getHeaderLine('X-Client-Signed-At'));
            $this->assertTrue(sodium_crypto_sign_verify_detached(
                base64_decode($psr->getHeaderLine('X-Client-Signature')),
                "get\n/v2/balances/bal_123\ntestmode=true\n".self::SIGNED_AT."\n\n".hash('sha256', ''),
                hex2bin(self::PUBLIC_KEY_HEX)
            ));

            return true;
        });
    }

    /** @test */
    public function requests_are_not_signed_without_a_key(): void
    {
        $client = new MockMollieClient([
            DynamicGetRequest::class => MockResponse::ok('balance'),
        ]);

        $client->send(new DynamicGetRequest('balances/bal_123'));

        $client->assertSent(function (PendingRequest $pendingRequest) {
            return ! $pendingRequest->headers()->has('X-Client-Signature');
        });
    }

    /** @test */
    public function signed_at_has_millisecond_precision_in_utc(): void
    {
        $signer = new RequestSigner(self::pem(), function () {
            return new DateTimeImmutable('2026-10-13T12:30:00+02:00');
        });

        $headers = $signer->headersFor(new Request('GET', 'https://api.mollie.com/v2/balances'));

        $this->assertSame('2026-10-13T10:30:00.000Z', $headers['X-Client-Signed-At']);
    }

    /** @test */
    public function it_accepts_a_pkcs8_v2_key_with_an_embedded_public_key(): void
    {
        // RFC 5958 OneAsymmetricKey (version 1) for the RFC 8032 test key; Node's crypto accepts the same DER.
        $der = hex2bin('3051020101300506032b657004220420'.self::SEED_HEX.'812100'.self::PUBLIC_KEY_HEX);
        $pem = "-----BEGIN PRIVATE KEY-----\n".chunk_split(base64_encode($der), 64, "\n")."-----END PRIVATE KEY-----\n";

        $signer = new RequestSigner($pem, function () {
            return new DateTimeImmutable(self::SIGNED_AT);
        });
        $headers = $signer->headersFor(new Request(
            'POST',
            'https://api.mollie.com/v2/payments',
            ['Idempotency-Key' => self::IDEMPOTENCY_KEY],
            self::POST_BODY
        ));

        $this->assertSame(self::POST_SIGNATURE, $headers['X-Client-Signature']);
    }

    /** @test */
    public function it_rejects_keys_that_are_not_ed25519(): void
    {
        $this->expectException(LogicException::class);

        new RequestSigner("-----BEGIN PRIVATE KEY-----\nMIGHAgEAMBMGByqGSM49AgEGCCqGSM49AwEHBG0wawIBAQQg\n-----END PRIVATE KEY-----");
    }

    private function signer(): RequestSigner
    {
        return new RequestSigner(self::pem(), function () {
            return new DateTimeImmutable(self::SIGNED_AT);
        });
    }

    private static function pem(): string
    {
        $der = hex2bin('302e020100300506032b657004220420'.self::SEED_HEX);

        return "-----BEGIN PRIVATE KEY-----\n".base64_encode($der)."\n-----END PRIVATE KEY-----\n";
    }
}
