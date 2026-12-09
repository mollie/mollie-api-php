<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\CreateDisputeResolutionRequest;
use Mollie\Api\Http\Requests\GetDisputeRequest;
use Mollie\Api\Http\Requests\ListDisputesRequest;
use Mollie\Api\Resources\Dispute;
use Mollie\Api\Resources\DisputeCollection;
use Mollie\Api\Resources\LazyCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class DisputeEndpointCollectionTest extends TestCase
{
    #[Test]
    public function page(): void
    {
        $client = new MockMollieClient([
            ListDisputesRequest::class => MockResponse::ok('dispute-list'),
        ]);

        $collection = $client->disputes->page('dsp_1', 5, ['status' => 'response-required', 'sort[updatedAt]' => 'asc']);

        $this->assertInstanceOf(DisputeCollection::class, $collection);
        $this->assertGreaterThan(0, $collection->count());
        $this->assertInstanceOf(Dispute::class, $collection[0]);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/disputes', $pendingRequest->getUri()->getPath());
            $this->assertSame('from=dsp_1&limit=5&status=response-required&sort%5BupdatedAt%5D=asc', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function iterator(): void
    {
        $client = new MockMollieClient([
            ListDisputesRequest::class => MockResponse::ok('dispute-list'),
        ]);

        $items = $client->disputes->iterator('dsp_1', 5, ['status' => 'response-required', 'sort[updatedAt]' => 'asc']);

        $this->assertInstanceOf(LazyCollection::class, $items);
        foreach ($items as $item) {
            $this->assertInstanceOf(Dispute::class, $item);
        }
    }

    #[Test]
    public function get(): void
    {
        $client = new MockMollieClient([
            GetDisputeRequest::class => MockResponse::ok('dispute'),
        ]);

        $resource = $client->disputes->get('dsp_1', 'evidence');

        $this->assertInstanceOf(Dispute::class, $resource);
        $this->assertSame('tr_5B8cwPMGnU6qLbRvo7qEZo', $resource->paymentId);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/disputes/dsp_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('embed=evidence', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function accept_loss(): void
    {
        $client = new MockMollieClient([
            CreateDisputeResolutionRequest::class => MockResponse::noContent(),
        ]);

        $client->disputes->acceptLoss('dsp_1');

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('POST', $pendingRequest->method());
            $this->assertSame('/v2/disputes/dsp_1/resolutions', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());
            $this->assertEquals([
                'type' => 'loss-accepted',
            ], json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }
}
