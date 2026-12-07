<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\GetFileRequest;
use Mollie\Api\Http\Requests\ListFilesRequest;
use Mollie\Api\Resources\File;
use Mollie\Api\Resources\FileCollection;
use Mollie\Api\Resources\LazyCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class FileEndpointCollectionTest extends TestCase
{
    #[Test]
    public function get(): void
    {
        $client = new MockMollieClient([
            GetFileRequest::class => MockResponse::ok('file'),
        ]);

        $resource = $client->files->get('file_1');

        $this->assertInstanceOf(File::class, $resource);
        $this->assertSame('shipping-receipt.pdf', $resource->filename);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/files/file_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function page(): void
    {
        $client = new MockMollieClient([
            ListFilesRequest::class => MockResponse::ok('file-list'),
        ]);

        $collection = $client->files->page(null, 10, ['purpose' => 'dispute-evidence']);

        $this->assertInstanceOf(FileCollection::class, $collection);
        $this->assertGreaterThan(0, $collection->count());
        $this->assertInstanceOf(File::class, $collection[0]);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/files', $pendingRequest->getUri()->getPath());
            $this->assertSame('limit=10&purpose=dispute-evidence', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }

    #[Test]
    public function iterator(): void
    {
        $client = new MockMollieClient([
            ListFilesRequest::class => MockResponse::ok('file-list'),
        ]);

        $items = $client->files->iterator(null, 10, ['purpose' => 'dispute-evidence']);

        $this->assertInstanceOf(LazyCollection::class, $items);
        foreach ($items as $item) {
            $this->assertInstanceOf(File::class, $item);
        }
    }
}
