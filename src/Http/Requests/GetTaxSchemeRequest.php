<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Resources\TaxScheme;
use Mollie\Api\Types\Method;

/**
 * Retrieve a tax scheme.
 *
 * @see https://docs.mollie.com/reference/get-tax-scheme
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\TaxScheme>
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
    protected ?string $hydratableResource = TaxScheme::class;

    public function __construct(
        private string $taxSchemeId,
    ) {
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "connect/tax-schemes/{$this->taxSchemeId}";
    }
}
