<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Factories\SubmitOnboardingDataRequestFactory;
use Mollie\Api\Http\Requests\GetOnboardingStatusRequest;
use Mollie\Api\Resources\Onboarding;

class OnboardingEndpointCollection extends EndpointCollection
{
    public function status(): Onboarding
    {
        return $this->send(new GetOnboardingStatusRequest);
    }

    /**
     * Submit organization and profile data to speed up onboarding.
     *
     * @param  array  $payload  An array with `organization` and/or `profile` details.
     *
     * @throws RequestException
     */
    public function submit(array $payload = []): void
    {
        $this->send(SubmitOnboardingDataRequestFactory::new()->withPayload($payload)->create());
    }
}
