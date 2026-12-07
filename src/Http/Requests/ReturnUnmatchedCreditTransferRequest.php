<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Resources\UnmatchedCreditTransferAction;
use Mollie\Api\Types\Method;

/**
 * Return an unmatched credit transfer to its sender.
 *
 * @see https://docs.mollie.com/reference/return-unmatched-credit-transfer
 */
class ReturnUnmatchedCreditTransferRequest extends ResourceHydratableRequest
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::POST;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = UnmatchedCreditTransferAction::class;

    private string $unmatchedCreditTransferId;

    public function __construct(
        string $unmatchedCreditTransferId
    ) {
        $this->unmatchedCreditTransferId = $unmatchedCreditTransferId;
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "unmatched-credit-transfers/{$this->unmatchedCreditTransferId}/return";
    }
}
