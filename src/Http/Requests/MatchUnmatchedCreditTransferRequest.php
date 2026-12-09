<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Resources\UnmatchedCreditTransferAction;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Match an unmatched credit transfer to payments.
 *
 * @see https://docs.mollie.com/reference/match-unmatched-credit-transfer
 */
class MatchUnmatchedCreditTransferRequest extends ResourceHydratableRequest implements HasPayload
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::POST;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = UnmatchedCreditTransferAction::class;

    private string $unmatchedCreditTransferId;

    private array $paymentIds;

    public function __construct(
        string $unmatchedCreditTransferId,
        array $paymentIds
    ) {
        $this->unmatchedCreditTransferId = $unmatchedCreditTransferId;
        $this->paymentIds = $paymentIds;
    }

    protected function defaultPayload(): array
    {
        return [
            'paymentIds' => $this->paymentIds,
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "unmatched-credit-transfers/{$this->unmatchedCreditTransferId}/match";
    }
}
