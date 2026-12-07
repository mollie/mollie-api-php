<?php

declare(strict_types=1);

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\ListDisputesRequest;

class ListDisputesRequestFactory extends RequestFactory
{
    public function create(): ListDisputesRequest
    {
        return new ListDisputesRequest(
            $this->query('from'),
            $this->query('limit'),
            $this->query('status'),
            $this->query('paymentId'),
            $this->query('sort[responseDueBefore]'),
            $this->query('sort[updatedAt]'),
            $this->query('updatedSince'),
            $this->query('cursor')
        );
    }
}
