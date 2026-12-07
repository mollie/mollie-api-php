<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Http\Request;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Update a tax scheme.
 *
 * @see https://docs.mollie.com/reference/update-tax-scheme
 */
class UpdateTaxSchemeRequest extends Request implements HasPayload
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::PATCH;

    private string $taxSchemeId;

    private array $transactionFees;

    public function __construct(
        string $taxSchemeId,
        array $transactionFees
    ) {
        $this->taxSchemeId = $taxSchemeId;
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
        return "connect/tax-schemes/{$this->taxSchemeId}";
    }
}
