<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\IsIteratable;
use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\BusinessAccountCollection;
use Mollie\Api\Traits\IsIteratableRequest;

/**
 * List business accounts.
 *
 * @see https://docs.mollie.com/reference/list-business-accounts
 */
class ListBusinessAccountsRequest extends PaginatedRequest implements IsIteratable, SupportsTestmodeInQuery
{
    use IsIteratableRequest;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = BusinessAccountCollection::class;

    private ?string $iban;

    private ?string $sort;

    public function __construct(
        ?string $from = null,
        ?int $limit = null,
        ?string $iban = null,
        ?string $sort = null
    ) {
        $this->iban = $iban;
        $this->sort = $sort;

        parent::__construct($from, $limit);
    }

    protected function defaultQuery(): array
    {
        return array_merge(parent::defaultQuery(), [
            'iban' => $this->iban,
            'sort' => $this->sort,
        ]);
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return 'business-accounts/accounts';
    }
}
