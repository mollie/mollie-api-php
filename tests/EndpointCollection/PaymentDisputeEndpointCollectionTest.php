<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\ListPaymentDisputesRequest;
use Mollie\Api\Resources\Dispute;
use Mollie\Api\Resources\DisputeCollection;
use Mollie\Api\Resources\LazyCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class PaymentDisputeEndpointCollectionTest extends TestCase
{
    #[Test]
    public function page_for_id(): void
    {
        $client = new MockMollieClient([
            ListPaymentDisputesRequest::class => MockResponse::ok('dispute-list'),
        ]);

        $collection = $client->paymentDisputes->pageForId('tr_1');

        $this->assertInstanceOf(DisputeCollection::class, $collection);
        $this->assertGreaterThan(0, $collection->count());
        $this->assertInstanceOf(Dispute::class, $collection[0]);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/payments/tr_1/disputes', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function iterator_for_id(): void
    {
        $client = new MockMollieClient([
            ListPaymentDisputesRequest::class => MockResponse::ok('dispute-list'),
        ]);

        $items = $client->paymentDisputes->iteratorForId('tr_1');

        $this->assertInstanceOf(LazyCollection::class, $items);
        foreach ($items as $item) {
            $this->assertInstanceOf(Dispute::class, $item);
        }
    }
}
