<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\CreateReportRequest;
use Mollie\Api\Http\Requests\GetReportRequest;
use Mollie\Api\Resources\Report;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ReportEndpointCollectionTest extends TestCase
{
    #[Test]
    public function create(): void
    {
        $client = new MockMollieClient([
            CreateReportRequest::class => new MockResponse([], 202),
        ]);

        $client->reports->create(['reportType' => 'transaction-margin', 'fromDate' => '2026-08-01', 'untilDate' => '2026-08-31']);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('POST', $pendingRequest->method());
            $this->assertSame('/v2/reports', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());
            $this->assertEquals([
                'reportType' => 'transaction-margin',
                'fromDate' => '2026-08-01',
                'untilDate' => '2026-08-31',
            ], json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }

    #[Test]
    public function get(): void
    {
        $client = new MockMollieClient([
            GetReportRequest::class => MockResponse::ok('report'),
        ]);

        $resource = $client->reports->get('rpt_1');

        $this->assertInstanceOf(Report::class, $resource);
        $this->assertSame('2026-09-01T09:16:12+00:00', $resource->downloadExpiresAt);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/reports/rpt_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }
}
