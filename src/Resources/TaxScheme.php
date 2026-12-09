<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

/**
 * The VAT treatment a platform applies to the transaction fees it invoices.
 *
 * @see https://docs.mollie.com/reference/get-tax-scheme
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class TaxScheme extends BaseResource
{
    public string $id;

    /**
     * The VAT rate, treatment and description applied to transaction fees.
     *
     * @var \stdClass|null
     */
    public $transactionFees;
}
