<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\IsIteratable;
use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\DisputeCollection;
use Mollie\Api\Traits\IsIteratableRequest;

/**
 * List disputes.
 *
 * @see https://docs.mollie.com/reference/list-disputes
 */
class ListDisputesRequest extends PaginatedRequest implements IsIteratable, SupportsTestmodeInQuery
{
    use IsIteratableRequest;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = DisputeCollection::class;

    private ?string $status;

    private ?string $paymentId;

    private ?string $sortResponseDueBefore;

    private ?string $sortUpdatedAt;

    private ?string $updatedSince;

    private ?string $cursor;

    public function __construct(
        ?string $from = null,
        ?int $limit = null,
        ?string $status = null,
        ?string $paymentId = null,
        ?string $sortResponseDueBefore = null,
        ?string $sortUpdatedAt = null,
        ?string $updatedSince = null,
        ?string $cursor = null
    ) {
        $this->status = $status;
        $this->paymentId = $paymentId;
        $this->sortResponseDueBefore = $sortResponseDueBefore;
        $this->sortUpdatedAt = $sortUpdatedAt;
        $this->updatedSince = $updatedSince;
        $this->cursor = $cursor;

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
