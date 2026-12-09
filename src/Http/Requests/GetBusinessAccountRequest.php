<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\BusinessAccount;
use Mollie\Api\Types\Method;

/**
 * Retrieve a business account.
 *
 * @see https://docs.mollie.com/reference/get-business-account
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\BusinessAccount>
 */
class GetBusinessAccountRequest extends ResourceHydratableRequest implements SupportsTestmodeInQuery
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::GET;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = BusinessAccount::class;

    public function __construct(
        private string $businessAccountId,
    ) {
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "business-accounts/accounts/{$this->businessAccountId}";
    }
}
