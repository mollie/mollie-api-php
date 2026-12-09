<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\IsIteratable;
use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\DisputeCollection;
use Mollie\Api\Traits\IsIteratableRequest;

/**
 * List the disputes of a payment.
 *
 * @see https://docs.mollie.com/reference/list-payment-disputes
 *
 * @extends PaginatedRequest<\Mollie\Api\Resources\DisputeCollection>
 */
class ListPaymentDisputesRequest extends PaginatedRequest implements IsIteratable, SupportsTestmodeInQuery
{
    use IsIteratableRequest;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = DisputeCollection::class;

    public function __construct(
        private string $paymentId,
        ?string $from = null,
        ?int $limit = null,
    ) {
        parent::__construct($from, $limit);
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "payments/{$this->paymentId}/disputes";
    }
}
