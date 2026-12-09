<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\GetUnmatchedCreditTransferRequest;
use Mollie\Api\Http\Requests\ListUnmatchedCreditTransfersRequest;
use Mollie\Api\Http\Requests\MatchUnmatchedCreditTransferRequest;
use Mollie\Api\Http\Requests\ReturnUnmatchedCreditTransferRequest;
use Mollie\Api\Resources\LazyCollection;
use Mollie\Api\Resources\UnmatchedCreditTransfer;
use Mollie\Api\Resources\UnmatchedCreditTransferAction;
use Mollie\Api\Resources\UnmatchedCreditTransferCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class UnmatchedCreditTransferEndpointCollectionTest extends TestCase
{
    #[Test]
    public function get(): void
    {
        $client = new MockMollieClient([
            GetUnmatchedCreditTransferRequest::class => MockResponse::ok('unmatched-credit-transfer'),
        ]);

        $resource = $client->unmatchedCreditTransfers->get('uct_1');

        $this->assertInstanceOf(UnmatchedCreditTransfer::class, $resource);
        $this->assertSame('NL91ABNA0417164300', $resource->source->iban);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/unmatched-credit-transfers/uct_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function match(): void
    {
        $client = new MockMollieClient([
            MatchUnmatchedCreditTransferRequest::class => MockResponse::created('unmatched-credit-transfer-action'),
        ]);

        $resource = $client->unmatchedCreditTransfers->match('uct_1', ['tr_1']);

        $this->assertInstanceOf(UnmatchedCreditTransferAction::class, $resource);
        $this->assertSame('match', $resource->action);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('POST', $pendingRequest->method());
            $this->assertSame('/v2/unmatched-credit-transfers/uct_1/match', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());
            $this->assertEquals([
                'paymentIds' => [
                    'tr_1',
                ],
            ], json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }

    #[Test]
    public function return_to_sender(): void
    {
        $client = new MockMollieClient([
            ReturnUnmatchedCreditTransferRequest::class => MockResponse::created('unmatched-credit-transfer-action'),
        ]);

        $resource = $client->unmatchedCreditTransfers->returnToSender('uct_1');

        $this->assertInstanceOf(UnmatchedCreditTransferAction::class, $resource);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('POST', $pendingRequest->method());
            $this->assertSame('/v2/unmatched-credit-transfers/uct_1/return', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function page(): void
    {
        $client = new MockMollieClient([
            ListUnmatchedCreditTransfersRequest::class => MockResponse::ok('unmatched-credit-transfer-list'),
        ]);

        $collection = $client->unmatchedCreditTransfers->page('uct_1');

        $this->assertInstanceOf(UnmatchedCreditTransferCollection::class, $collection);
        $this->assertGreaterThan(0, $collection->count());
        $this->assertInstanceOf(UnmatchedCreditTransfer::class, $collection[0]);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/unmatched-credit-transfers', $pendingRequest->getUri()->getPath());
            $this->assertSame('from=uct_1', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function iterator(): void
    {
        $client = new MockMollieClient([
            ListUnmatchedCreditTransfersRequest::class => MockResponse::ok('unmatched-credit-transfer-list'),
        ]);

        $items = $client->unmatchedCreditTransfers->iterator('uct_1');

        $this->assertInstanceOf(LazyCollection::class, $items);
        foreach ($items as $item) {
            $this->assertInstanceOf(UnmatchedCreditTransfer::class, $item);
        }
    }
}
