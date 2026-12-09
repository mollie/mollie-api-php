<?php

declare(strict_types=1);

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\ListBusinessAccountDraftTransfersRequest;

class ListBusinessAccountDraftTransfersRequestFactory extends RequestFactory
{
    public function create(): ListBusinessAccountDraftTransfersRequest
    {
        return new ListBusinessAccountDraftTransfersRequest(
            $this->query('from'),
            $this->query('limit'),
            $this->query('status')
        );
    }
}
