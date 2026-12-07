<?php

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
