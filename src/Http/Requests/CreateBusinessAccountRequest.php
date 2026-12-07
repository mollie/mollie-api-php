<?php

declare(strict_types=1);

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
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\BusinessAccount>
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
    protected ?string $hydratableResource = BusinessAccount::class;

    public function __construct(
        private string $name,
        private string $currency,
    ) {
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
