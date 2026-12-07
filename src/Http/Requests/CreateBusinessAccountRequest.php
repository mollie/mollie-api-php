<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Contracts\SupportsTestmodeInPayload;
use Mollie\Api\Resources\BusinessAccount;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Create a business account.
 *
 * @see https://docs.mollie.com/reference/create-business-account
 */
class CreateBusinessAccountRequest extends ResourceHydratableRequest implements HasPayload, SupportsTestmodeInPayload
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::POST;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = BusinessAccount::class;

    private string $name;

    private string $currency;

    public function __construct(
        string $name,
        string $currency
    ) {
        $this->name = $name;
        $this->currency = $currency;
    }

    protected function defaultPayload(): array
    {
        return [
            'name' => $this->name,
            'currency' => $this->currency,
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return 'business-accounts/accounts';
    }
}
