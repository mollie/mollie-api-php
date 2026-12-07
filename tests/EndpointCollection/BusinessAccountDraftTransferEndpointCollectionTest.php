<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\CancelBusinessAccountDraftTransferRequest;
use Mollie\Api\Http\Requests\CreateBusinessAccountDraftTransferRequest;
use Mollie\Api\Http\Requests\GetBusinessAccountDraftTransferRequest;
use Mollie\Api\Http\Requests\ListBusinessAccountDraftTransfersRequest;
use Mollie\Api\Resources\BusinessAccountDraftTransfer;
use Mollie\Api\Resources\BusinessAccountDraftTransferCollection;
use Mollie\Api\Resources\LazyCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class BusinessAccountDraftTransferEndpointCollectionTest extends TestCase
{
    #[Test]
    public function create(): void
    {
        $client = new MockMollieClient([
            CreateBusinessAccountDraftTransferRequest::class => MockResponse::created('business-account-draft-transfer'),
        ]);

        $resource = $client->businessAccountDraftTransfers->create(['debtorIban' => 'NL55MLLE0123456789', 'creditor' => ['fullName' => 'Jan Jansen', 'account' => ['iban' => 'NL02ABNA0123456789']], 'amount' => ['currency' => 'EUR', 'value' => '100.00'], 'description' => 'Invoice 12345', 'scheduledExecutionDate' => '2025-03-01']);

        $this->assertInstanceOf(BusinessAccountDraftTransfer::class, $resource);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('POST', $pendingRequest->method());
            $this->assertSame('/v2/business-accounts/draft-transfers', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());
            $this->assertEquals([
                'debtorIban' => 'NL55MLLE0123456789',
                'creditor' => [
                    'fullName' => 'Jan Jansen',
                    'account' => [
                        'iban' => 'NL02ABNA0123456789',
                    ],
                ],
                'amount' => [
                    'currency' => 'EUR',
                    'value' => '100.00',
                ],
                'description' => 'Invoice 12345',
                'scheduledExecutionDate' => '2025-03-01',
            ], json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }

    #[Test]
    public function create_does_not_send_a_debtor(): void
    {
        $client = new MockMollieClient([
            CreateBusinessAccountDraftTransferRequest::class => MockResponse::created('business-account-draft-transfer'),
        ]);

        // The spec's create body has no debtor; the debtor is the business account behind debtorIban.
        $client->businessAccountDraftTransfers->create(['debtorIban' => 'NL55MLLE0123456789', 'creditor' => ['fullName' => 'Jan Jansen', 'account' => ['iban' => 'NL02ABNA0123456789']], 'amount' => ['currency' => 'EUR', 'value' => '100.00'], 'description' => 'Invoice 12345', 'debtor' => ['fullName' => 'Acme B.V.']]);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertArrayNotHasKey('debtor', json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }

    #[Test]
    public function create_requires_a_description(): void
    {
        $client = new MockMollieClient([
            CreateBusinessAccountDraftTransferRequest::class => MockResponse::created('business-account-draft-transfer'),
        ]);

        $this->expectException(\TypeError::class);

        $client->businessAccountDraftTransfers->create(['debtorIban' => 'NL55MLLE0123456789', 'creditor' => ['fullName' => 'Jan Jansen', 'account' => ['iban' => 'NL02ABNA0123456789']], 'amount' => ['currency' => 'EUR', 'value' => '100.00']]);
    }

    #[Test]
    public function get(): void
    {
        $client = new MockMollieClient([
            GetBusinessAccountDraftTransferRequest::class => MockResponse::ok('business-account-draft-transfer'),
        ]);

        $resource = $client->businessAccountDraftTransfers->get('badrt_1');

        $this->assertInstanceOf(BusinessAccountDraftTransfer::class, $resource);
        $this->assertSame('2025-03-01', $resource->scheduledExecutionDate);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/business-accounts/draft-transfers/badrt_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function cancel(): void
    {
        $client = new MockMollieClient([
            CancelBusinessAccountDraftTransferRequest::class => MockResponse::ok('business-account-draft-transfer'),
        ]);

        $resource = $client->businessAccountDraftTransfers->cancel('badrt_1');

        $this->assertInstanceOf(BusinessAccountDraftTransfer::class, $resource);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('DELETE', $pendingRequest->method());
            $this->assertSame('/v2/business-accounts/draft-transfers/badrt_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function page(): void
    {
        $client = new MockMollieClient([
            ListBusinessAccountDraftTransfersRequest::class => MockResponse::ok('business-account-draft-transfer-list'),
        ]);

        $collection = $client->businessAccountDraftTransfers->page(null, null, ['status' => 'pending-review']);

        $this->assertInstanceOf(BusinessAccountDraftTransferCollection::class, $collection);
        $this->assertGreaterThan(0, $collection->count());
        $this->assertInstanceOf(BusinessAccountDraftTransfer::class, $collection[0]);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/business-accounts/draft-transfers', $pendingRequest->getUri()->getPath());
            $this->assertSame('status=pending-review', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function iterator(): void
    {
        $client = new MockMollieClient([
            ListBusinessAccountDraftTransfersRequest::class => MockResponse::ok('business-account-draft-transfer-list'),
        ]);

        $items = $client->businessAccountDraftTransfers->iterator(null, null, ['status' => 'pending-review']);

        $this->assertInstanceOf(LazyCollection::class, $items);
        foreach ($items as $item) {
            $this->assertInstanceOf(BusinessAccountDraftTransfer::class, $item);
        }
    }
}
