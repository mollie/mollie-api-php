<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\IsIteratable;
use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\DisputeCollection;
use Mollie\Api\Traits\IsIteratableRequest;

/**
 * List disputes.
 *
 * @see https://docs.mollie.com/reference/list-disputes
 *
 * @extends PaginatedRequest<\Mollie\Api\Resources\DisputeCollection>
 */
class ListDisputesRequest extends PaginatedRequest implements IsIteratable, SupportsTestmodeInQuery
{
    use IsIteratableRequest;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = DisputeCollection::class;

    public function __construct(
        ?string $from = null,
        ?int $limit = null,
        private ?string $status = null,
        private ?string $paymentId = null,
        private ?string $sortResponseDueBefore = null,
        private ?string $sortUpdatedAt = null,
        private ?string $updatedSince = null,
        private ?string $cursor = null,
    ) {
        parent::__construct($from, $limit);
    }

    protected function defaultQuery(): array
    {
        return array_merge(parent::defaultQuery(), [
            'status' => $this->status,
            'paymentId' => $this->paymentId,
            'sort[responseDueBefore]' => $this->sortResponseDueBefore,
            'sort[updatedAt]' => $this->sortUpdatedAt,
            'updatedSince' => $this->updatedSince,
            'cursor' => $this->cursor,
        ]);
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return 'disputes';
    }
}
