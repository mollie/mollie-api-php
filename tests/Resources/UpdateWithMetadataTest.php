<?php

declare(strict_types=1);

namespace Tests\Resources;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\GetCustomerRequest;
use Mollie\Api\Http\Requests\GetSubscriptionRequest;
use Mollie\Api\Http\Requests\UpdateCustomerRequest;
use Mollie\Api\Http\Requests\UpdateSubscriptionRequest;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class UpdateWithMetadataTest extends TestCase
{
    #[Test]
    public function it_updates_a_retrieved_customer_that_has_metadata(): void
    {
        $data = [
            'resource' => 'customer',
            'id' => 'cst_kEn1PlbGa',
            'name' => 'Customer A',
            'metadata' => ['tier' => 'gold', 'address' => ['city' => 'Amsterdam']],
        ];

        $client = new MockMollieClient([
            GetCustomerRequest::class => MockResponse::ok($data),
            UpdateCustomerRequest::class => MockResponse::ok($data),
        ]);

        $customer = $client->customers->get('cst_kEn1PlbGa');
        $customer->name = 'Customer B';
        $customer->update();

        $this->assertSentPayload($client, UpdateCustomerRequest::class, [
            'name' => 'Customer B',
            'metadata' => ['tier' => 'gold', 'address' => ['city' => 'Amsterdam']],
        ]);
    }

    #[Test]
    public function it_updates_a_retrieved_subscription_that_has_metadata(): void
    {
        $data = [
            'resource' => 'subscription',
            'id' => 'sub_rVKGtNd6s3',
            'customerId' => 'cst_kEn1PlbGa',
            'amount' => ['currency' => 'EUR', 'value' => '10.00'],
            'times' => 4,
            'interval' => '1 month',
            'startDate' => '2026-01-01',
            'description' => 'Monthly',
            'metadata' => ['plan' => 'small'],
        ];

        $client = new MockMollieClient([
            GetSubscriptionRequest::class => MockResponse::ok($data),
            UpdateSubscriptionRequest::class => MockResponse::ok($data),
        ]);

        $subscription = $client->subscriptions->getForId('cst_kEn1PlbGa', 'sub_rVKGtNd6s3');
        $subscription->description = 'Monthly payment';
        $subscription->update();

        $this->assertSentPayload($client, UpdateSubscriptionRequest::class, [
            'amount' => ['currency' => 'EUR', 'value' => '10.00'],
            'times' => 4,
            'interval' => '1 month',
            'startDate' => '2026-01-01',
            'description' => 'Monthly payment',
            'metadata' => ['plan' => 'small'],
        ]);
    }

    private function assertSentPayload(MockMollieClient $client, string $requestClass, array $expected): void
    {
        $client->assertSent(function (PendingRequest $pendingRequest) use ($requestClass, $expected) {
            if (! $pendingRequest->getRequest() instanceof $requestClass) {
                return false;
            }

            $this->assertEquals(
                $expected,
                json_decode(json_encode($pendingRequest->payload()->all()), true)
            );

            return true;
        });
    }
}
