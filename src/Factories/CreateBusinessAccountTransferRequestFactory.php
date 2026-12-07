<?php

declare(strict_types=1);

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\CreateBusinessAccountTransferRequest;

class CreateBusinessAccountTransferRequestFactory extends RequestFactory
{
    public function create(): CreateBusinessAccountTransferRequest
    {
        return new CreateBusinessAccountTransferRequest(
            $this->payload('debtorIban'),
            $this->payload('creditor'),
            $this->transformFromPayload('amount', fn ($item) => MoneyFactory::new($item)->create()),
            $this->payload('transferScheme'),
            $this->payload('description'),
            $this->payload('metadata')
        );
    }
}
