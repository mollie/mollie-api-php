<?php

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\SubmitOnboardingDataRequest;

class SubmitOnboardingDataRequestFactory extends RequestFactory
{
    public function create(): SubmitOnboardingDataRequest
    {
        return new SubmitOnboardingDataRequest(
            $this->payload('organization'),
            $this->payload('profile')
        );
    }
}
