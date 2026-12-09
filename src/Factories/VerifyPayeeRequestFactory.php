<?php

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\VerifyPayeeRequest;

class VerifyPayeeRequestFactory extends RequestFactory
{
    public function create(): VerifyPayeeRequest
    {
        return new VerifyPayeeRequest(
            $this->payload('creditorBankAccount')
        );
    }
}
