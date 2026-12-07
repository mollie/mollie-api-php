<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\GetOnboardingStatusRequest;
use Mollie\Api\Http\Requests\SubmitOnboardingDataRequest;
use Mollie\Api\Resources\Onboarding;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class OnboardingEndpointCollectionTest extends TestCase
{
    #[Test]
    public function it_can_get_status()
    {
        $client = new MockMollieClient([
            GetOnboardingStatusRequest::class => MockResponse::ok('onboarding'),
        ]);

        /** @var Onboarding $onboarding */
        $onboarding = $client->onboarding->status();

        $this->assertInstanceOf(Onboarding::class, $onboarding);
        $this->assertEquals('onboarding', $onboarding->resource);
        $this->assertNotEmpty($onboarding->name);
        $this->assertNotEmpty($onboarding->status);
        $this->assertNotEmpty($onboarding->canReceivePayments);
        $this->assertNotEmpty($onboarding->canReceiveSettlements);
    }

    #[Test]
    public function it_can_submit_onboarding_data(): void
    {
        $client = new MockMollieClient([
            SubmitOnboardingDataRequest::class => MockResponse::noContent(),
        ]);

        $client->onboarding->submit([
            'organization' => ['name' => 'Mollie B.V.', 'vatRegulation' => 'dutch'],
            'profile' => ['url' => 'https://www.mollie.com'],
        ]);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('POST', $pendingRequest->method());
            $this->assertSame('/v2/onboarding/me', $pendingRequest->getUri()->getPath());
            $this->assertSame([
                'organization' => ['name' => 'Mollie B.V.', 'vatRegulation' => 'dutch'],
                'profile' => ['url' => 'https://www.mollie.com'],
            ], json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }
}
