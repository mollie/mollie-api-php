<?php

declare(strict_types=1);

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\ListBusinessAccountTransactionsRequest;

class ListBusinessAccountTransactionsRequestFactory extends RequestFactory
{
    private string $businessAccountId;

    public function __construct(string $businessAccountId)
    {
        $this->businessAccountId = $businessAccountId;
    }

    public function create(): ListBusinessAccountTransactionsRequest
    {
        return new ListBusinessAccountTransactionsRequest(
            $this->businessAccountId,
            $this->query('from'),
            $this->query('limit'),
            $this->query('creditDebitIndicator'),
            $this->query('processedAfter'),
            $this->query('processedBefore'),
            $this->query('sort')
        );
    }
}
