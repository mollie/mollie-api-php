<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Http\Request;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Update a client's billing configuration.
 *
 * @see https://docs.mollie.com/reference/update-billing-configuration
 */
class UpdateBillingConfigurationRequest extends Request implements HasPayload
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::PATCH;

    private string $organizationId;

    private ?string $taxSchemeId;

    private ?string $invoiceTemplateId;

    public function __construct(
        string $organizationId,
        ?string $taxSchemeId = null,
        ?string $invoiceTemplateId = null
    ) {
        $this->organizationId = $organizationId;
        $this->taxSchemeId = $taxSchemeId;
        $this->invoiceTemplateId = $invoiceTemplateId;
    }

    protected function defaultPayload(): array
    {
        return [
            'taxSchemeId' => $this->taxSchemeId,
            'invoiceTemplateId' => $this->invoiceTemplateId,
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
