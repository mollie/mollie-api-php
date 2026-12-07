<?php

declare(strict_types=1);

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\CreateBusinessAccountRequest;

class CreateBusinessAccountRequestFactory extends RequestFactory
{
    public function create(): CreateBusinessAccountRequest
    {
        return new CreateBusinessAccountRequest(
            $this->payload('name'),
            $this->payload('currency')
        );
    }
}
