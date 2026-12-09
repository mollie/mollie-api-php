<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\GetBusinessAccountTransactionRequest;
use Mollie\Api\Http\Requests\ListBusinessAccountTransactionsRequest;
use Mollie\Api\Resources\BusinessAccountTransaction;
use Mollie\Api\Resources\BusinessAccountTransactionCollection;
use Mollie\Api\Resources\LazyCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class BusinessAccountTransactionEndpointCollectionTest extends TestCase
{
    #[Test]
    public function get_for_id(): void
    {
        $client = new MockMollieClient([
            GetBusinessAccountTransactionRequest::class => MockResponse::ok('business-account-transaction'),
        ]);

        $resource = $client->businessAccountTransactions->getForId('ba_1', 'batr_1');

        $this->assertInstanceOf(BusinessAccountTransaction::class, $resource);
        $this->assertSame('debit', $resource->creditDebitIndicator);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/business-accounts/accounts/ba_1/transactions/batr_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function page_for_id(): void
    {
        $client = new MockMollieClient([
            ListBusinessAccountTransactionsRequest::class => MockResponse::ok('business-account-transaction-list'),
        ]);

        $collection = $client->businessAccountTransactions->pageForId('ba_1', null, 2, ['creditDebitIndicator' => 'credit']);

        $this->assertInstanceOf(BusinessAccountTransactionCollection::class, $collection);
        $this->assertGreaterThan(0, $collection->count());
        $this->assertInstanceOf(BusinessAccountTransaction::class, $collection[0]);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/business-accounts/accounts/ba_1/transactions', $pendingRequest->getUri()->getPath());
            $this->assertSame('limit=2&creditDebitIndicator=credit', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function iterator_for_id(): void
    {
        $client = new MockMollieClient([
            ListBusinessAccountTransactionsRequest::class => MockResponse::ok('business-account-transaction-list'),
        ]);

        $items = $client->businessAccountTransactions->iteratorForId('ba_1', null, 2, ['creditDebitIndicator' => 'credit']);

        $this->assertInstanceOf(LazyCollection::class, $items);
        foreach ($items as $item) {
            $this->assertInstanceOf(BusinessAccountTransaction::class, $item);
        }
    }
}
