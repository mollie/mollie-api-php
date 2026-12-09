<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Resources\UnmatchedCreditTransfer;
use Mollie\Api\Types\Method;

/**
 * Retrieve an unmatched credit transfer.
 *
 * @see https://docs.mollie.com/reference/get-unmatched-credit-transfer
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\UnmatchedCreditTransfer>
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
    protected ?string $hydratableResource = UnmatchedCreditTransfer::class;

    public function __construct(
        private string $unmatchedCreditTransferId,
    ) {
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "unmatched-credit-transfers/{$this->unmatchedCreditTransferId}";
    }
}
