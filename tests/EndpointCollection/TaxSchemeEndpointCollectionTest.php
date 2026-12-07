<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\CreateTaxSchemeRequest;
use Mollie\Api\Http\Requests\DeleteTaxSchemeRequest;
use Mollie\Api\Http\Requests\GetTaxSchemeRequest;
use Mollie\Api\Http\Requests\ListTaxSchemesRequest;
use Mollie\Api\Http\Requests\UpdateTaxSchemeRequest;
use Mollie\Api\Resources\LazyCollection;
use Mollie\Api\Resources\TaxScheme;
use Mollie\Api\Resources\TaxSchemeCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class TaxSchemeEndpointCollectionTest extends TestCase
{
    #[Test]
    public function create(): void
    {
        $client = new MockMollieClient([
            CreateTaxSchemeRequest::class => MockResponse::created('tax-scheme'),
        ]);

        $resource = $client->taxSchemes->create(['transactionFees' => ['vat' => ['rate' => '21', 'treatment' => 'standard']]]);

        $this->assertInstanceOf(TaxScheme::class, $resource);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('POST', $pendingRequest->method());
            $this->assertSame('/v2/connect/tax-schemes', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());
            $this->assertEquals([
                'transactionFees' => [
                    'vat' => [
                        'rate' => '21',
                        'treatment' => 'standard',
                    ],
                ],
            ], json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }

    #[Test]
    public function get(): void
    {
        $client = new MockMollieClient([
            GetTaxSchemeRequest::class => MockResponse::ok('tax-scheme'),
        ]);

        $resource = $client->taxSchemes->get('taxs_1');

        $this->assertInstanceOf(TaxScheme::class, $resource);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/connect/tax-schemes/taxs_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function update(): void
    {
        $client = new MockMollieClient([
            UpdateTaxSchemeRequest::class => MockResponse::noContent(),
        ]);

        $client->taxSchemes->update('taxs_1', ['transactionFees' => ['vat' => ['rate' => '9']]]);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('PATCH', $pendingRequest->method());
            $this->assertSame('/v2/connect/tax-schemes/taxs_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());
            $this->assertEquals([
                'transactionFees' => [
                    'vat' => [
                        'rate' => '9',
                    ],
                ],
            ], json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }

    #[Test]
    public function delete(): void
    {
        $client = new MockMollieClient([
            DeleteTaxSchemeRequest::class => MockResponse::noContent(),
        ]);

        $client->taxSchemes->delete('taxs_1');

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('DELETE', $pendingRequest->method());
            $this->assertSame('/v2/connect/tax-schemes/taxs_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function page(): void
    {
        $client = new MockMollieClient([
            ListTaxSchemesRequest::class => MockResponse::ok('tax-scheme-list'),
        ]);

        $collection = $client->taxSchemes->page();

        $this->assertInstanceOf(TaxSchemeCollection::class, $collection);
        $this->assertGreaterThan(0, $collection->count());
        $this->assertInstanceOf(TaxScheme::class, $collection[0]);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/connect/tax-schemes', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function iterator(): void
    {
        $client = new MockMollieClient([
            ListTaxSchemesRequest::class => MockResponse::ok('tax-scheme-list'),
        ]);

        $items = $client->taxSchemes->iterator();

        $this->assertInstanceOf(LazyCollection::class, $items);
        foreach ($items as $item) {
            $this->assertInstanceOf(TaxScheme::class, $item);
        }
    }
}
