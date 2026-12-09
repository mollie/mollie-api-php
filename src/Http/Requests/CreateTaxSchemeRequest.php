<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Resources\TaxScheme;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Create a tax scheme.
 *
 * @see https://docs.mollie.com/reference/create-tax-scheme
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
    protected $hydratableResource = TaxScheme::class;

    private array $transactionFees;

    public function __construct(
        array $transactionFees
    ) {
        $this->transactionFees = $transactionFees;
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
