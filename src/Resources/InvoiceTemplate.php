<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

/**
 * A template for the invoices a platform sends to its connected clients.
 *
 * @see https://docs.mollie.com/reference/get-invoice-template
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class InvoiceTemplate extends BaseResource
{
    public string $id;

    public ?string $name = null;

    public ?string $locale = null;

    public ?string $memo = null;

    /**
     * How invoices are delivered: 'email' and/or 'e-invoice'.
     */
    public ?array $deliveryMethods = null;
}
