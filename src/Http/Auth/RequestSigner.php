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
     * DER encoding of the Ed25519 algorithm identifier (OID 1.3.101.112).
     */
    private const ED25519_ALGORITHM = '300506032b6570';

    private string $secretKey;

    /**
     * @var callable(): DateTimeImmutable
     */
    private $clock;

    /**
     * @param  string  $privateKey  An Ed25519 private key in PEM format: PKCS#8 v1, as written by
     *                              `openssl genpkey -algorithm Ed25519`, or PKCS#8 v2 (RFC 5958).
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

    /**
     * Read the 32-byte seed from a PKCS#8 v1 or v2 (RFC 5958 OneAsymmetricKey) Ed25519 key:
     * SEQUENCE { INTEGER version, SEQUENCE { OID 1.3.101.112 }, OCTET STRING { OCTET STRING seed }, ... }.
     */
    private static function seedFromPem(string $pem): string
    {
        $base64 = preg_replace('/-----(BEGIN|END) PRIVATE KEY-----|\s+/', '', $pem);
        $der = base64_decode((string) $base64, true);

        $key = is_string($der) ? self::readDer($der, 0, 0x30) : null;
        $version = $key !== null ? self::readDer($der, $key['start'], 0x02) : null;
        $algorithm = $version !== null ? self::readDer($der, $version['end'], 0x30) : null;
        $privateKey = $algorithm !== null ? self::readDer($der, $algorithm['end'], 0x04) : null;
        $seed = $privateKey !== null ? self::readDer($der, $privateKey['start'], 0x04) : null;

        if (
            $seed === null
            || ! in_array(substr($der, $version['start'], $version['end'] - $version['start']), ["\x00", "\x01"], true)
            || bin2hex(substr($der, $algorithm['start'] - 2, $algorithm['end'] - $algorithm['start'] + 2)) !== self::ED25519_ALGORITHM
            || $seed['end'] - $seed['start'] !== 32
        ) {
            throw new LogicException('The request signing key must be an Ed25519 private key in PEM format (PKCS#8 v1 as written by `openssl genpkey -algorithm Ed25519`, or PKCS#8 v2).');
        }

        return substr($der, $seed['start'], 32);
    }

    /**
     * Read the DER element with the given tag at $offset.
     *
     * @return array{start: int, end: int}|null The byte range of its contents.
     */
    private static function readDer(string $der, int $offset, int $tag): ?array
    {
        if (strlen($der) < $offset + 2 || ord($der[$offset]) !== $tag) {
            return null;
        }

        $length = ord($der[$offset + 1]);
        $start = $offset + 2;

        if ($length > 0x80) {
            $bytes = $length & 0x7F;
            if ($bytes > 2 || strlen($der) < $start + $bytes) {
                return null;
            }
            $length = (int) hexdec(bin2hex(substr($der, $start, $bytes)));
            $start += $bytes;
        } elseif ($length === 0x80) {
            return null;
        }

        return $start + $length <= strlen($der) ? ['start' => $start, 'end' => $start + $length] : null;
    }
}
