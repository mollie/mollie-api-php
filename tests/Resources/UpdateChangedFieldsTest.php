<?php

declare(strict_types=1);

namespace Tests\Resources;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\GetCustomerRequest;
use Mollie\Api\Http\Requests\GetProfileRequest;
use Mollie\Api\Http\Requests\GetSubscriptionRequest;
use Mollie\Api\Http\Requests\UpdateCustomerRequest;
use Mollie\Api\Http\Requests\UpdateProfileRequest;
use Mollie\Api\Http\Requests\UpdateSubscriptionRequest;
use Mollie\Api\Resources\Customer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class UpdateChangedFieldsTest extends TestCase
{
    #[Test]
    public function it_sends_only_the_changed_fields_of_a_retrieved_customer_that_has_metadata(): void
    {
        $data = [
            'resource' => 'customer',
            'id' => 'cst_kEn1PlbGa',
            'mode' => 'live',
            'name' => 'Customer A',
            'email' => 'a@example.org',
            'locale' => 'de_DE',
            'metadata' => ['tier' => 'gold', 'address' => ['city' => 'Amsterdam']],
        ];

        $client = new MockMollieClient([
            GetCustomerRequest::class => MockResponse::ok($data),
            UpdateCustomerRequest::class => MockResponse::ok($data),
        ]);

        $customer = $client->customers->get('cst_kEn1PlbGa');
        $customer->name = 'Customer B';
        $customer->metadata->address->city = 'Rotterdam';
        $customer->update();

        $this->assertSentPayload($client, UpdateCustomerRequest::class, [
            'name' => 'Customer B',
            'metadata' => ['tier' => 'gold', 'address' => ['city' => 'Rotterdam']],
        ]);
    }

    #[Test]
    public function it_sends_every_field_of_a_customer_that_was_not_retrieved(): void
    {
        $client = new MockMollieClient([
            UpdateCustomerRequest::class => MockResponse::ok(['resource' => 'customer', 'id' => 'cst_manual']),
        ]);

        $customer = new Customer($client);
        $customer->id = 'cst_manual';
        $customer->name = 'Customer A';
        $customer->email = 'a@example.org';
        $customer->update();

        $this->assertSentPayload($client, UpdateCustomerRequest::class, [
            'name' => 'Customer A',
            'email' => 'a@example.org',
        ]);
    }

    #[Test]
    public function it_sends_only_the_changed_fields_of_a_retrieved_subscription(): void
    {
        $data = [
            'resource' => 'subscription',
            'id' => 'sub_rVKGtNd6s3',
            'customerId' => 'cst_kEn1PlbGa',
            'mode' => 'live',
            'status' => 'active',
            'amount' => ['currency' => 'EUR', 'value' => '10.00'],
            'times' => 4,
            'interval' => '1 month',
            'startDate' => '2026-01-01',
            'description' => 'Monthly',
            'webhookUrl' => 'https://example.org/webhook',
            'mandateId' => 'mdt_38HS4fsS',
            'metadata' => ['plan' => 'small'],
        ];

        $client = new MockMollieClient([
            GetSubscriptionRequest::class => MockResponse::ok($data),
            UpdateSubscriptionRequest::class => MockResponse::ok($data),
        ]);

        $subscription = $client->subscriptions->getForId('cst_kEn1PlbGa', 'sub_rVKGtNd6s3');
        $subscription->webhookUrl = 'https://example.org/aftercare';
        $subscription->update();

        $this->assertSentPayload($client, UpdateSubscriptionRequest::class, [
            'webhookUrl' => 'https://example.org/aftercare',
        ]);
    }

    #[Test]
    public function it_sends_only_the_changed_fields_of_a_retrieved_profile(): void
    {
        $data = [
            'resource' => 'profile',
            'id' => 'pfl_QkEhN94Ba',
            'mode' => 'live',
            'name' => 'Shop',
            'website' => 'https://shop.example.org',
            'email' => 'info@shop.example.org',
            'phone' => '+31208202070',
            'businessCategory' => 'OTHER_MERCHANDISE',
            'status' => 'verified',
        ];

        $client = new MockMollieClient([
            GetProfileRequest::class => MockResponse::ok($data),
            UpdateProfileRequest::class => MockResponse::ok($data),
        ]);

        $profile = $client->profiles->get('pfl_QkEhN94Ba');
        $profile->name = 'Shop 2';
        $profile->update();

        $this->assertSentPayload($client, UpdateProfileRequest::class, [
            'name' => 'Shop 2',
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
