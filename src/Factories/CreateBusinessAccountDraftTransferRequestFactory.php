<?php

declare(strict_types=1);

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\CreateBusinessAccountDraftTransferRequest;

class CreateBusinessAccountDraftTransferRequestFactory extends RequestFactory
{
    public function create(): CreateBusinessAccountDraftTransferRequest
    {
        return new CreateBusinessAccountDraftTransferRequest(
            $this->payload('debtorIban'),
            $this->payload('creditor'),
            $this->transformFromPayload('amount', fn ($item) => MoneyFactory::new($item)->create()),
            $this->payload('description'),
            $this->payload('scheduledExecutionDate'),
            $this->payload('debtor')
        );
    }
}
