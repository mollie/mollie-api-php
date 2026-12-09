<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Factories\UpdateBillingConfigurationRequestFactory;
use Mollie\Api\Http\Requests\GetBillingConfigurationRequest;
use Mollie\Api\Resources\BillingConfiguration;

class BillingConfigurationEndpointCollection extends EndpointCollection
{
    /**
     * Retrieve a client's billing configuration.
     *
     * @throws RequestException
     */
    public function get(string $organizationId, ?string $embed = null): BillingConfiguration
    {
        /** @var BillingConfiguration */
        return $this->send(new GetBillingConfigurationRequest($organizationId, $embed));
    }

    /**
     * Update a client's billing configuration.
     *
     * @throws RequestException
     */
    public function update(string $organizationId, array $payload = []): void
    {
        $request = UpdateBillingConfigurationRequestFactory::new($organizationId)
            ->withPayload($payload)
            ->create();

        $this->send($request);
    }
}
