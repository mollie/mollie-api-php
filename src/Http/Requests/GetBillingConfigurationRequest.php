<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Resources\BillingConfiguration;
use Mollie\Api\Types\Method;

/**
 * Retrieve a client's billing configuration.
 *
 * @see https://docs.mollie.com/reference/get-billing-configuration
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\BillingConfiguration>
 */
class GetBillingConfigurationRequest extends ResourceHydratableRequest
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::GET;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = BillingConfiguration::class;

    public function __construct(
        private string $organizationId,
        private ?string $embed = null,
    ) {
    }

    protected function defaultQuery(): array
    {
        return [
            '_embed' => $this->embed,
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "clients/{$this->organizationId}/billing-configuration";
    }
}
