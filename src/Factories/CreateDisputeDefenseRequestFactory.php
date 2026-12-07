<?php

declare(strict_types=1);

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\CreateDisputeDefenseRequest;

class CreateDisputeDefenseRequestFactory extends RequestFactory
{
    private string $disputeId;

    public function __construct(string $disputeId)
    {
        $this->disputeId = $disputeId;
    }

    public function create(): CreateDisputeDefenseRequest
    {
        return new CreateDisputeDefenseRequest(
            $this->disputeId,
            $this->payload('evidence'),
            $this->payload('description')
        );
    }
}
