<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\CreateInvoiceTemplateRequest;
use Mollie\Api\Http\Requests\DeleteInvoiceTemplateRequest;
use Mollie\Api\Http\Requests\GetInvoiceTemplateRequest;
use Mollie\Api\Http\Requests\ListInvoiceTemplatesRequest;
use Mollie\Api\Http\Requests\UpdateInvoiceTemplateRequest;
use Mollie\Api\Resources\InvoiceTemplate;
use Mollie\Api\Resources\InvoiceTemplateCollection;
use Mollie\Api\Resources\LazyCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class InvoiceTemplateEndpointCollectionTest extends TestCase
{
    #[Test]
    public function create(): void
    {
        $client = new MockMollieClient([
            CreateInvoiceTemplateRequest::class => MockResponse::created('invoice-template'),
        ]);

        $resource = $client->invoiceTemplates->create(['name' => 'Dutch invoice', 'locale' => 'nl_NL', 'deliveryMethods' => ['email']]);

        $this->assertInstanceOf(InvoiceTemplate::class, $resource);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('POST', $pendingRequest->method());
            $this->assertSame('/v2/connect/invoice-templates', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());
            $this->assertEquals([
                'name' => 'Dutch invoice',
                'locale' => 'nl_NL',
                'deliveryMethods' => [
                    'email',
                ],
            ], json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }

    #[Test]
    public function get(): void
    {
        $client = new MockMollieClient([
            GetInvoiceTemplateRequest::class => MockResponse::ok('invoice-template'),
        ]);

        $resource = $client->invoiceTemplates->get('invt_1');

        $this->assertInstanceOf(InvoiceTemplate::class, $resource);
        $this->assertSame('nl_NL', $resource->locale);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/connect/invoice-templates/invt_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function update(): void
    {
        $client = new MockMollieClient([
            UpdateInvoiceTemplateRequest::class => MockResponse::noContent(),
        ]);

        $client->invoiceTemplates->update('invt_1', ['memo' => 'Thank you']);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('PATCH', $pendingRequest->method());
            $this->assertSame('/v2/connect/invoice-templates/invt_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());
            $this->assertEquals([
                'memo' => 'Thank you',
            ], json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }

    #[Test]
    public function delete(): void
    {
        $client = new MockMollieClient([
            DeleteInvoiceTemplateRequest::class => MockResponse::noContent(),
        ]);

        $client->invoiceTemplates->delete('invt_1');

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('DELETE', $pendingRequest->method());
            $this->assertSame('/v2/connect/invoice-templates/invt_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function page(): void
    {
        $client = new MockMollieClient([
            ListInvoiceTemplatesRequest::class => MockResponse::ok('invoice-template-list'),
        ]);

        $collection = $client->invoiceTemplates->page(null, 10);

        $this->assertInstanceOf(InvoiceTemplateCollection::class, $collection);
        $this->assertGreaterThan(0, $collection->count());
        $this->assertInstanceOf(InvoiceTemplate::class, $collection[0]);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/connect/invoice-templates', $pendingRequest->getUri()->getPath());
            $this->assertSame('limit=10', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function iterator(): void
    {
        $client = new MockMollieClient([
            ListInvoiceTemplatesRequest::class => MockResponse::ok('invoice-template-list'),
        ]);

        $items = $client->invoiceTemplates->iterator(null, 10);

        $this->assertInstanceOf(LazyCollection::class, $items);
        foreach ($items as $item) {
            $this->assertInstanceOf(InvoiceTemplate::class, $item);
        }
    }
}
