<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Resources\BillingConfiguration;
use Mollie\Api\Types\Method;

/**
 * Retrieve a client's billing configuration.
 *
 * @see https://docs.mollie.com/reference/get-billing-configuration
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
    protected $hydratableResource = BillingConfiguration::class;

    private string $organizationId;

    private ?string $embed;

    public function __construct(
        string $organizationId,
        ?string $embed = null
    ) {
        $this->organizationId = $organizationId;
        $this->embed = $embed;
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
