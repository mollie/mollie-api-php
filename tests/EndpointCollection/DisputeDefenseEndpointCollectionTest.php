<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\CreateDisputeDefenseRequest;
use Mollie\Api\Http\Requests\GetDisputeDefenseRequest;
use Mollie\Api\Http\Requests\ListDisputeDefensesRequest;
use Mollie\Api\Resources\DisputeDefense;
use Mollie\Api\Resources\DisputeDefenseCollection;
use Mollie\Api\Resources\LazyCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class DisputeDefenseEndpointCollectionTest extends TestCase
{
    #[Test]
    public function create_for_id(): void
    {
        $client = new MockMollieClient([
            CreateDisputeDefenseRequest::class => MockResponse::created('dispute-defense'),
        ]);

        $resource = $client->disputeDefenses->createForId('dsp_1', ['evidence' => [['fileId' => 'file_1', 'type' => 'shipping-proof']], 'description' => 'Delivered']);

        $this->assertInstanceOf(DisputeDefense::class, $resource);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('POST', $pendingRequest->method());
            $this->assertSame('/v2/disputes/dsp_1/defenses', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());
            $this->assertEquals([
                'evidence' => [
                    [
                        'fileId' => 'file_1',
                        'type' => 'shipping-proof',
                    ],
                ],
                'description' => 'Delivered',
            ], json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }

    #[Test]
    public function get_for_id(): void
    {
        $client = new MockMollieClient([
            GetDisputeDefenseRequest::class => MockResponse::ok('dispute-defense'),
        ]);

        $resource = $client->disputeDefenses->getForId('dsp_1', 'dspd_1');

        $this->assertInstanceOf(DisputeDefense::class, $resource);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/disputes/dsp_1/defenses/dspd_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function page_for_id(): void
    {
        $client = new MockMollieClient([
            ListDisputeDefensesRequest::class => MockResponse::ok('dispute-defense-list'),
        ]);

        $collection = $client->disputeDefenses->pageForId('dsp_1');

        $this->assertInstanceOf(DisputeDefenseCollection::class, $collection);
        $this->assertGreaterThan(0, $collection->count());
        $this->assertInstanceOf(DisputeDefense::class, $collection[0]);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/disputes/dsp_1/defenses', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function iterator_for_id(): void
    {
        $client = new MockMollieClient([
            ListDisputeDefensesRequest::class => MockResponse::ok('dispute-defense-list'),
        ]);

        $items = $client->disputeDefenses->iteratorForId('dsp_1');

        $this->assertInstanceOf(LazyCollection::class, $items);
        foreach ($items as $item) {
            $this->assertInstanceOf(DisputeDefense::class, $item);
        }
    }
}
