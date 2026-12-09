<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\IsIteratable;
use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\DisputeDefenseCollection;
use Mollie\Api\Traits\IsIteratableRequest;

/**
 * List the defenses of a dispute.
 *
 * @see https://docs.mollie.com/reference/list-defenses
 *
 * @extends PaginatedRequest<\Mollie\Api\Resources\DisputeDefenseCollection>
 */
class ListDisputeDefensesRequest extends PaginatedRequest implements IsIteratable, SupportsTestmodeInQuery
{
    use IsIteratableRequest;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = DisputeDefenseCollection::class;

    public function __construct(
        private string $disputeId,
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
        return "disputes/{$this->disputeId}/defenses";
    }
}
