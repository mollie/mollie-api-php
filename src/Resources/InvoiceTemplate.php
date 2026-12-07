<?php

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
    /**
     * @var string
     */
    public $id;

    /**
     * @var string|null
     */
    public $name;

    /**
     * @var string|null
     */
    public $locale;

    /**
     * @var string|null
     */
    public $memo;

    /**
     * How invoices are delivered: 'email' and/or 'e-invoice'.
     *
     * @var array|null
     */
    public $deliveryMethods;
}
