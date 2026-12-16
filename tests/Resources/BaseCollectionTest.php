<?php

declare(strict_types=1);

namespace Tests\Resources;

use Mollie\Api\Contracts\Connector;
use Mollie\Api\Http\Response;
use Mollie\Api\Resources\BaseCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use stdClass;

class BaseCollectionTest extends TestCase
{
    private Connector $connectorMock;

    private Response $response;

    protected function setUp(): void
    {
        $this->connectorMock = $this->createMock(Connector::class);
        $this->response = $this->createMock(Response::class);
    }

    #[Test]
    public function constructor_initializes_collection_properly()
    {
        $items = ['item1', 'item2'];
        $links = new stdClass;
        $links->self = 'https://api.mollie.com/v2/test';

        $collection = new TestCollection($this->connectorMock, $items, $links);

        $collection->setResponse($this->response);

        $this->assertCount(2, $collection);
        $this->assertSame($items, $collection->getArrayCopy());
        $this->assertSame($links, $collection->_links);
    }

    #[Test]
    public function contains_returns_true_when_item_exists()
    {
        $items = [
            'apple',
            'banana',
            'orange',
        ];

        $collection = new TestCollection($this->connectorMock, $items);
        $collection->setResponse($this->response);

        $this->assertTrue($collection->contains(fn ($item) => $item === 'banana'));
    }

    #[Test]
    public function contains_returns_false_when_item_does_not_exist()
    {
        $items = [
            'apple',
            'banana',
            'orange',
        ];

        $collection = new TestCollection($this->connectorMock, $items);
        $collection->setResponse($this->response);
        $this->assertFalse($collection->contains(fn ($item) => $item === 'grape'));
    }

    #[Test]
    public function filter_returns_filtered_collection()
    {
        $items = [
            'apple',
            'banana',
            'orange',
        ];

        $collection = new TestCollection($this->connectorMock, $items);
        $collection->setResponse($this->response);
        $filtered = $collection->filter(fn ($item) => $item !== 'banana');

        $this->assertCount(2, $filtered);
        $this->assertContains('apple', $filtered);
        $this->assertContains('orange', $filtered);
        $this->assertNotContains('banana', $filtered);

        // Verify it returns a new collection instance
        $this->assertInstanceOf(TestCollection::class, $filtered);
        $this->assertNotSame($collection, $filtered);
    }

    #[Test]
    public function first_returns_first_item()
    {
        $collection = new TestCollection($this->connectorMock, ['item1', 'item2']);
        $collection->setResponse($this->response);
        $this->assertEquals('item1', $collection->first());
    }

    #[Test]
    public function first_where_returns_first_item_where_condition_is_true()
    {
        $collection = new TestCollection($this->connectorMock, [
            ['id' => 'item1'],
            ['id' => 'item2'],
        ]);
        $collection->setResponse($this->response);
        $this->assertEquals(['id' => 'item2'], $collection->firstWhere('id', 'item2'));
        $this->assertEquals(['id' => 'item1'], $collection->firstWhere(fn ($item) => $item['id'] === 'item1'));
    }

    #[Test]
    public function first_and_first_where_return_null_without_a_warning_when_nothing_matches()
    {
        $empty = new TestCollection($this->connectorMock, []);
        $empty->setResponse($this->response);

        $collection = new TestCollection($this->connectorMock, [['id' => 'item1']]);
        $collection->setResponse($this->response);

        // Frameworks such as Laravel turn warnings into exceptions.
        set_error_handler(fn (int $level, string $message) => throw new \ErrorException($message, 0, $level));

        try {
            $this->assertNull($empty->first());
            $this->assertNull($collection->firstWhere('id', 'item2'));
        } finally {
            restore_error_handler();
        }
    }

    #[Test]
    public function get_collection_resource_name_returns_name()
    {
        $this->assertEquals('test_collection', TestCollection::getCollectionResourceName());
    }

    #[Test]
    public function get_collection_resource_name_throws_exception_when_empty()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Collection name not set');

        EmptyCollection::getCollectionResourceName();
    }
}

class TestCollection extends BaseCollection
{
    public static string $collectionName = 'test_collection';
}

class EmptyCollection extends BaseCollection
{
    // Intentionally empty collection name
}
