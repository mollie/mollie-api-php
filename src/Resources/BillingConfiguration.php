<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

/**
 * The tax scheme and invoice template a platform uses to bill one of its clients.
 *
 * @see https://docs.mollie.com/reference/get-billing-configuration
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class BillingConfiguration extends BaseResource
{
    public ?string $taxSchemeId = null;

    public ?string $invoiceTemplateId = null;
}
