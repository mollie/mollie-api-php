<?php

declare(strict_types=1);

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\UpdateBillingConfigurationRequest;

class UpdateBillingConfigurationRequestFactory extends RequestFactory
{
    private string $organizationId;

    public function __construct(string $organizationId)
    {
        $this->organizationId = $organizationId;
    }

    public function create(): UpdateBillingConfigurationRequest
    {
        return new UpdateBillingConfigurationRequest(
            $this->organizationId,
            $this->payload('taxSchemeId'),
            $this->payload('invoiceTemplateId')
        );
    }
}
