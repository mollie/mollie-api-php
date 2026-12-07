<?php

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\CreateTaxSchemeRequest;

class CreateTaxSchemeRequestFactory extends RequestFactory
{
    public function create(): CreateTaxSchemeRequest
    {
        return new CreateTaxSchemeRequest(
            $this->payload('transactionFees')
        );
    }
}
