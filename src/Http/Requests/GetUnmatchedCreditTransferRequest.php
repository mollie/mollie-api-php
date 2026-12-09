<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Resources\UnmatchedCreditTransfer;
use Mollie\Api\Types\Method;

/**
 * Retrieve an unmatched credit transfer.
 *
 * @see https://docs.mollie.com/reference/get-unmatched-credit-transfer
 */
class GetUnmatchedCreditTransferRequest extends ResourceHydratableRequest
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::GET;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = UnmatchedCreditTransfer::class;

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
        return "unmatched-credit-transfers/{$this->unmatchedCreditTransferId}";
    }
}
