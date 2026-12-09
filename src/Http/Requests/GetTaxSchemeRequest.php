<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Resources\TaxScheme;
use Mollie\Api\Types\Method;

/**
 * Retrieve a tax scheme.
 *
 * @see https://docs.mollie.com/reference/get-tax-scheme
 */
class GetTaxSchemeRequest extends ResourceHydratableRequest
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::GET;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = TaxScheme::class;

    private string $taxSchemeId;

    public function __construct(
        string $taxSchemeId
    ) {
        $this->taxSchemeId = $taxSchemeId;
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "connect/tax-schemes/{$this->taxSchemeId}";
    }
}
