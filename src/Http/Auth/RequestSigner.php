<?php

namespace Mollie\Api\Http\Auth;

use DateTimeImmutable;
use DateTimeZone;
use Mollie\Api\Exceptions\LogicException;
use Psr\Http\Message\RequestInterface;

/**
 * Signs outgoing requests with an Ed25519 private key, as described at
 * https://docs.mollie.com/reference/request-signing.
 *
 * The signed payload is these six lines, joined with "\n":
 * lowercase HTTP method, request path, canonical query string,
 * X-Client-Signed-At value, Idempotency-Key value (or ""), and the
 * lowercase hex SHA-256 of the request body.
 */
class RequestSigner
{
    public const SIGNATURE_HEADER = 'X-Client-Signature';

    public const SIGNED_AT_HEADER = 'X-Client-Signed-At';

    public const IDEMPOTENCY_KEY_HEADER = 'Idempotency-Key';

    /**
     * DER prefix of a PKCS#8 encoded Ed25519 private key; the 32-byte seed follows it.
     */
    private const PKCS8_ED25519_PREFIX = '302e020100300506032b657004220420';

    private string $secretKey;

    /**
     * @var callable(): DateTimeImmutable
     */
    private $clock;

    /**
     * @param  string  $privateKey  An Ed25519 private key in PEM (PKCS#8) format, as written by
     *                              `openssl genpkey -algorithm Ed25519`.
     * @param  (callable(): DateTimeImmutable)|null  $clock
     */
    public function __construct(string $privateKey, ?callable $clock = null)
    {
        if (! function_exists('sodium_crypto_sign_detached')) {
            throw new LogicException('Request signing requires the sodium extension (ext-sodium).');
        }

        $this->secretKey = sodium_crypto_sign_secretkey(
            sodium_crypto_sign_seed_keypair(self::seedFromPem($privateKey))
        );
        $this->clock = $clock ?? function (): DateTimeImmutable {
            return new DateTimeImmutable('now', new DateTimeZone('UTC'));
        };
    }

    public static function fromFile(string $path, ?callable $clock = null): self
    {
        $contents = @file_get_contents($path);

        if ($contents === false) {
            throw new LogicException("Unable to read the request signing key at {$path}.");
        }

        return new self($contents, $clock);
    }

    /**
     * Return the X-Client-Signature and X-Client-Signed-At headers for a request.
     *
     * @return array<string, string>
     */
    public function headersFor(RequestInterface $request): array
    {
        $signedAt = ($this->clock)()
            ->setTimezone(new DateTimeZone('UTC'))
            ->format('Y-m-d\TH:i:s.v\Z');

        $payload = self::payload(
            $request->getMethod(),
            $request->getUri()->getPath(),
            $request->getUri()->getQuery(),
            $signedAt,
            $request->getHeaderLine(self::IDEMPOTENCY_KEY_HEADER),
            (string) $request->getBody()
        );

        return [
            self::SIGNATURE_HEADER => base64_encode(sodium_crypto_sign_detached($payload, $this->secretKey)),
            self::SIGNED_AT_HEADER => $signedAt,
        ];
    }

    /**
     * Build the payload that gets signed.
     *
     * @param  string  $query  The query string as sent on the wire, without the leading "?".
     */
    public static function payload(
        string $method,
        string $path,
        string $query,
        string $signedAt,
        string $idempotencyKey,
        string $body
    ): string {
        return implode("\n", [
            strtolower($method),
            $path,
            self::canonicalQuery($query),
            $signedAt,
            $idempotencyKey,
            hash('sha256', $body),
        ]);
    }

    /**
     * Sort the query parameters by key and encode keys and values the way
     * JavaScript's encodeURIComponent does, matching Mollie's reference example.
     */
    public static function canonicalQuery(string $query): string
    {
        if ($query === '') {
            return '';
        }

        $pairs = [];
        foreach (explode('&', $query) as $index => $pair) {
            if ($pair === '') {
                continue;
            }

            $parts = explode('=', $pair, 2);
            $pairs[] = [urldecode($parts[0]), urldecode($parts[1] ?? ''), $index];
        }

        usort($pairs, fn (array $a, array $b) => strcmp($a[0], $b[0]) ?: $a[2] <=> $b[2]);

        return implode('&', array_map(
            fn (array $pair) => self::encodeUriComponent($pair[0]).'='.self::encodeUriComponent($pair[1]),
            $pairs
        ));
    }

    private static function encodeUriComponent(string $value): string
    {
        return strtr(rawurlencode($value), [
            '%21' => '!',
            '%27' => "'",
            '%28' => '(',
            '%29' => ')',
            '%2A' => '*',
        ]);
    }

    private static function seedFromPem(string $pem): string
    {
        $base64 = preg_replace('/-----(BEGIN|END) PRIVATE KEY-----|\s+/', '', $pem);
        $der = base64_decode((string) $base64, true);

        if ($der === false || strlen($der) !== 48 || bin2hex(substr($der, 0, 16)) !== self::PKCS8_ED25519_PREFIX) {
            throw new LogicException('The request signing key must be an Ed25519 private key in PEM (PKCS#8) format.');
        }

        return substr($der, 16);
    }
}
