<?php

declare(strict_types=1);

namespace Tests\Http\Adapter;

use Composer\CaBundle\CaBundle;
use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Http\Adapter\CurlFactory;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\DynamicGetRequest;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

class CurlFactoryTest extends TestCase
{
    #[Test]
    public function configures_tls_verification_and_ca_bundle_options(): void
    {
        $factory = CurlFactory::new('https://api.mollie.com/v2/payments', $this->pendingRequest());

        $options = $this->optionsFor($factory);

        $this->assertSame(true, $options[CURLOPT_SSL_VERIFYPEER]);
        $this->assertSame(2, $options[CURLOPT_SSL_VERIFYHOST]);
        $this->assertSame(CaBundle::getBundledCaBundlePath(), $options[CURLOPT_CAINFO]);
        $this->assertFileExists($options[CURLOPT_CAINFO]);
    }

    #[Test]
    public function keeps_a_supplied_content_type(): void
    {
        $factory = CurlFactory::new('https://api.mollie.com/v2/files', $this->pendingRequest())
            ->withHeaders(['content-type' => 'multipart/form-data; boundary=abc', 'Accept' => 'application/json']);

        $this->assertSame(
            ['content-type: multipart/form-data; boundary=abc', 'Accept: application/json'],
            $this->optionsFor($factory)[CURLOPT_HTTPHEADER]
        );
    }

    #[Test]
    public function defaults_the_content_type_to_json(): void
    {
        $factory = CurlFactory::new('https://api.mollie.com/v2/payments', $this->pendingRequest())
            ->withHeaders(['Accept' => 'application/json']);

        $this->assertSame(
            ['Accept: application/json', 'Content-Type: application/json'],
            $this->optionsFor($factory)[CURLOPT_HTTPHEADER]
        );
    }

    /**
     * @return array<int, mixed>
     */
    private function optionsFor(CurlFactory $factory): array
    {
        $property = new ReflectionProperty($factory, 'options');

        return $property->getValue($factory);
    }

    private function pendingRequest(): PendingRequest
    {
        return new PendingRequest(new MockMollieClient, new DynamicGetRequest('/v2/payments'));
    }
}
