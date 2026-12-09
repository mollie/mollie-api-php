<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\CreateBusinessAccountRequest;
use Mollie\Api\Http\Requests\GetBusinessAccountRequest;
use Mollie\Api\Http\Requests\ListBusinessAccountsRequest;
use Mollie\Api\Resources\BusinessAccount;
use Mollie\Api\Resources\BusinessAccountCollection;
use Mollie\Api\Resources\LazyCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class BusinessAccountEndpointCollectionTest extends TestCase
{
    #[Test]
    public function create(): void
    {
        $client = new MockMollieClient([
            CreateBusinessAccountRequest::class => MockResponse::created('business-account'),
        ]);

        $resource = $client->businessAccounts->create(['name' => 'Savings', 'currency' => 'EUR']);

        $this->assertInstanceOf(BusinessAccount::class, $resource);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('POST', $pendingRequest->method());
            $this->assertSame('/v2/business-accounts/accounts', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());
            $this->assertEquals([
                'name' => 'Savings',
                'currency' => 'EUR',
            ], json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }

    #[Test]
    public function get(): void
    {
        $client = new MockMollieClient([
            GetBusinessAccountRequest::class => MockResponse::ok('business-account'),
        ]);

        $resource = $client->businessAccounts->get('ba_1');

        $this->assertInstanceOf(BusinessAccount::class, $resource);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/business-accounts/accounts/ba_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function page(): void
    {
        $client = new MockMollieClient([
            ListBusinessAccountsRequest::class => MockResponse::ok('business-account-list'),
        ]);

        $collection = $client->businessAccounts->page(null, null, ['iban' => 'NL95MLLE1234567890']);

        $this->assertInstanceOf(BusinessAccountCollection::class, $collection);
        $this->assertGreaterThan(0, $collection->count());
        $this->assertInstanceOf(BusinessAccount::class, $collection[0]);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/business-accounts/accounts', $pendingRequest->getUri()->getPath());
            $this->assertSame('iban=NL95MLLE1234567890', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function iterator(): void
    {
        $client = new MockMollieClient([
            ListBusinessAccountsRequest::class => MockResponse::ok('business-account-list'),
        ]);

        $items = $client->businessAccounts->iterator(null, null, ['iban' => 'NL95MLLE1234567890']);

        $this->assertInstanceOf(LazyCollection::class, $items);
        foreach ($items as $item) {
            $this->assertInstanceOf(BusinessAccount::class, $item);
        }
    }
}
