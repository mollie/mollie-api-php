<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

use Mollie\Api\Contracts\Arrayable;
use Mollie\Api\Contracts\RetainsRawAttributes;
use Mollie\Api\Traits\HasAnyResourceToArray;
use Mollie\Api\Traits\HasMode;
use Mollie\Api\Types\BusinessAccountStatus;

/**
 * A Mollie business account.
 *
 * @see https://docs.mollie.com/reference/get-business-account
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class BusinessAccount extends BaseResource implements Arrayable, RetainsRawAttributes
{
    use HasAnyResourceToArray;
    use HasMode;

    public string $id;

    /**
     * 'live' or 'test'.
     */
    public ?string $mode = null;

    /**
     * The account holder name, account name, currency, IBAN and BIC.
     *
     * @var \stdClass|null
     */
    public $accountDetails;

    /**
     * The current balance, as `total`.
     *
     * @var \stdClass|null
     */
    public $balance;

    public BusinessAccountStatus|string $status;

    public string $createdAt;
}
