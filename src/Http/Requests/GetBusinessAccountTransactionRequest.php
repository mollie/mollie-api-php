<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\BusinessAccountTransaction;
use Mollie\Api\Types\Method;

/**
 * Retrieve a transaction of a business account.
 *
 * @see https://docs.mollie.com/reference/get-business-account-transaction
 */
class GetBusinessAccountTransactionRequest extends ResourceHydratableRequest implements SupportsTestmodeInQuery
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::GET;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = BusinessAccountTransaction::class;

    private string $businessAccountId;

    private string $transactionId;

    public function __construct(
        string $businessAccountId,
        string $transactionId
    ) {
        $this->businessAccountId = $businessAccountId;
        $this->transactionId = $transactionId;
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "business-accounts/accounts/{$this->businessAccountId}/transactions/{$this->transactionId}";
    }
}
