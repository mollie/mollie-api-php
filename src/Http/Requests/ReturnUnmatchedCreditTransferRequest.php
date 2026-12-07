<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Resources\UnmatchedCreditTransferAction;
use Mollie\Api\Types\Method;

/**
 * Return an unmatched credit transfer to its sender.
 *
 * @see https://docs.mollie.com/reference/return-unmatched-credit-transfer
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\UnmatchedCreditTransferAction>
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
    protected ?string $hydratableResource = UnmatchedCreditTransferAction::class;

    public function __construct(
        private string $unmatchedCreditTransferId,
    ) {
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "unmatched-credit-transfers/{$this->unmatchedCreditTransferId}/return";
    }
}
