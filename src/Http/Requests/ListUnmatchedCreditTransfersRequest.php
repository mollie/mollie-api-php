<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\IsIteratable;
use Mollie\Api\Resources\UnmatchedCreditTransferCollection;
use Mollie\Api\Traits\IsIteratableRequest;

/**
 * List unmatched credit transfers.
 *
 * @see https://docs.mollie.com/reference/list-unmatched-credit-transfers
 *
 * @extends PaginatedRequest<\Mollie\Api\Resources\UnmatchedCreditTransferCollection>
 */
class ListUnmatchedCreditTransfersRequest extends PaginatedRequest implements IsIteratable
{
    use IsIteratableRequest;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = UnmatchedCreditTransferCollection::class;

    public function __construct(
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
        return 'unmatched-credit-transfers';
    }
}
