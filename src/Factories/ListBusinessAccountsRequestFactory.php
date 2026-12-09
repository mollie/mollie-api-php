<?php

declare(strict_types=1);

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\ListBusinessAccountsRequest;

class ListBusinessAccountsRequestFactory extends RequestFactory
{
    public function create(): ListBusinessAccountsRequest
    {
        return new ListBusinessAccountsRequest(
            $this->query('from'),
            $this->query('limit'),
            $this->query('iban'),
            $this->query('sort')
        );
    }
}
