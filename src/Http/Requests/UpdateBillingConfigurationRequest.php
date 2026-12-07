<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\PreservesNullPayloadValues;
use Mollie\Api\Http\Request;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Update a client's billing configuration.
 *
 * Only the keys you pass are sent. Pass null to detach a tax scheme or invoice template.
 *
 * @see https://docs.mollie.com/reference/update-billing-configuration
 */
class UpdateBillingConfigurationRequest extends Request implements PreservesNullPayloadValues
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::PATCH;

    private string $organizationId;

    private array $billingConfiguration;

    /**
     * @param  array{taxSchemeId?: string|null, invoiceTemplateId?: string|null}  $billingConfiguration
     */
    public function __construct(string $organizationId, array $billingConfiguration = [])
    {
        $this->organizationId = $organizationId;
        $this->billingConfiguration = $billingConfiguration;
    }

    protected function defaultPayload(): array
    {
        return array_intersect_key($this->billingConfiguration, array_flip(['taxSchemeId', 'invoiceTemplateId']));
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "clients/{$this->organizationId}/billing-configuration";
    }
}
