<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\IsIteratable;
use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\BusinessAccountDraftTransferCollection;
use Mollie\Api\Traits\IsIteratableRequest;

/**
 * List draft transfers.
 *
 * @see https://docs.mollie.com/reference/list-draft-transfers
 *
 * @extends PaginatedRequest<\Mollie\Api\Resources\BusinessAccountDraftTransferCollection>
 */
class ListBusinessAccountDraftTransfersRequest extends PaginatedRequest implements IsIteratable, SupportsTestmodeInQuery
{
    use IsIteratableRequest;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = BusinessAccountDraftTransferCollection::class;

    public function __construct(
        ?string $from = null,
        ?int $limit = null,
        private ?string $status = null,
    ) {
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
