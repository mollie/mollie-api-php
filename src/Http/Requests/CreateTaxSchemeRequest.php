<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Resources\TaxScheme;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Create a tax scheme.
 *
 * @see https://docs.mollie.com/reference/create-tax-scheme
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\TaxScheme>
 */
class CreateTaxSchemeRequest extends ResourceHydratableRequest implements HasPayload
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::POST;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = TaxScheme::class;

    public function __construct(
        private array $transactionFees,
    ) {
    }

    protected function defaultPayload(): array
    {
        return [
            'transactionFees' => $this->transactionFees,
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return 'connect/tax-schemes';
    }
}
