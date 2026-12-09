<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\IsIteratable;
use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\BusinessAccountTransactionCollection;
use Mollie\Api\Traits\IsIteratableRequest;

/**
 * List the transactions of a business account.
 *
 * @see https://docs.mollie.com/reference/list-business-account-transactions
 */
class ListBusinessAccountTransactionsRequest extends PaginatedRequest implements IsIteratable, SupportsTestmodeInQuery
{
    use IsIteratableRequest;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = BusinessAccountTransactionCollection::class;

    private string $businessAccountId;

    private ?string $creditDebitIndicator;

    private ?string $processedAfter;

    private ?string $processedBefore;

    private ?string $sort;

    public function __construct(
        string $businessAccountId,
        ?string $from = null,
        ?int $limit = null,
        ?string $creditDebitIndicator = null,
        ?string $processedAfter = null,
        ?string $processedBefore = null,
        ?string $sort = null
    ) {
        $this->businessAccountId = $businessAccountId;
        $this->creditDebitIndicator = $creditDebitIndicator;
        $this->processedAfter = $processedAfter;
        $this->processedBefore = $processedBefore;
        $this->sort = $sort;

        parent::__construct($from, $limit);
    }

    protected function defaultQuery(): array
    {
        return array_merge(parent::defaultQuery(), [
            'creditDebitIndicator' => $this->creditDebitIndicator,
            'processedAfter' => $this->processedAfter,
            'processedBefore' => $this->processedBefore,
            'sort' => $this->sort,
        ]);
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "business-accounts/accounts/{$this->businessAccountId}/transactions";
    }
}
