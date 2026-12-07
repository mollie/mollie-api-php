<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\IsIteratable;
use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\BusinessAccountDraftTransferCollection;
use Mollie\Api\Traits\IsIteratableRequest;

/**
 * List draft transfers.
 *
 * @see https://docs.mollie.com/reference/list-draft-transfers
 */
class ListBusinessAccountDraftTransfersRequest extends PaginatedRequest implements IsIteratable, SupportsTestmodeInQuery
{
    use IsIteratableRequest;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = BusinessAccountDraftTransferCollection::class;

    private ?string $status;

    public function __construct(
        ?string $from = null,
        ?int $limit = null,
        ?string $status = null
    ) {
        $this->status = $status;

        parent::__construct($from, $limit);
    }

    protected function defaultQuery(): array
    {
        return array_merge(parent::defaultQuery(), [
            'status' => $this->status,
        ]);
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return 'business-accounts/draft-transfers';
    }
}
