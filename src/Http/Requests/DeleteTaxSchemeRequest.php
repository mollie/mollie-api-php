<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Http\Request;
use Mollie\Api\Types\Method;

/**
 * Delete a tax scheme.
 *
 * @see https://docs.mollie.com/reference/delete-tax-scheme
 */
class DeleteTaxSchemeRequest extends Request
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::DELETE;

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
