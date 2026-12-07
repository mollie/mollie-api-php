<?php

declare(strict_types=1);

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\UpdateTaxSchemeRequest;

class UpdateTaxSchemeRequestFactory extends RequestFactory
{
    private string $taxSchemeId;

    public function __construct(string $taxSchemeId)
    {
        $this->taxSchemeId = $taxSchemeId;
    }

    public function create(): UpdateTaxSchemeRequest
    {
        return new UpdateTaxSchemeRequest(
            $this->taxSchemeId,
            $this->payload('transactionFees')
        );
    }
}
