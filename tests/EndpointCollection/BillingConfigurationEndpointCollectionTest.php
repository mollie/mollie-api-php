<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\GetBillingConfigurationRequest;
use Mollie\Api\Http\Requests\UpdateBillingConfigurationRequest;
use Mollie\Api\Resources\BillingConfiguration;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class BillingConfigurationEndpointCollectionTest extends TestCase
{
    #[Test]
    public function get(): void
    {
        $client = new MockMollieClient([
            GetBillingConfigurationRequest::class => MockResponse::ok('billing-configuration'),
        ]);

        $resource = $client->billingConfigurations->get('org_1', 'tax-scheme,invoice-template');

        $this->assertInstanceOf(BillingConfiguration::class, $resource);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/clients/org_1/billing-configuration', $pendingRequest->getUri()->getPath());
            $this->assertSame('_embed=tax-scheme%2Cinvoice-template', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function update(): void
    {
        $client = new MockMollieClient([
            UpdateBillingConfigurationRequest::class => MockResponse::noContent(),
        ]);

        $client->billingConfigurations->update('org_1', ['taxSchemeId' => 'taxs_1', 'invoiceTemplateId' => 'invt_1']);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('PATCH', $pendingRequest->method());
            $this->assertSame('/v2/clients/org_1/billing-configuration', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());
            $this->assertEquals([
                'taxSchemeId' => 'taxs_1',
                'invoiceTemplateId' => 'invt_1',
            ], json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }

    #[Test]
    public function update_sends_an_explicit_null_and_omits_keys_that_were_not_passed(): void
    {
        $client = new MockMollieClient([
            UpdateBillingConfigurationRequest::class => MockResponse::noContent(),
        ]);

        $client->billingConfigurations->update('org_1', ['taxSchemeId' => null]);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('{"taxSchemeId":null}', (string) $pendingRequest->createPsrRequest()->getBody());

            return true;
        });
    }
}
