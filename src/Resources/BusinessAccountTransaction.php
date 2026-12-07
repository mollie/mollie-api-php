<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

use Mollie\Api\Http\Data\Money;
use Mollie\Api\Traits\HasMode;

/**
 * A transaction on a business account.
 *
 * @see https://docs.mollie.com/reference/get-business-account-transaction
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class BusinessAccountTransaction extends BaseResource
{
    use HasMode;

    public string $id;

    /**
     * 'live' or 'test'.
     */
    public ?string $mode = null;

    public ?string $businessAccountId = null;

    /**
     * 'credit' or 'debit'.
     */
    public ?string $creditDebitIndicator = null;

    public ?string $type = null;

    public Money $amount;

    public ?string $description = null;

    /**
     * @var \stdClass|null
     */
    public $counterparty;

    /**
     * The account balance after this transaction.
     *
     * @var \stdClass|null
     */
    public $afterBalance;

    public ?string $processedAt = null;

    public string $createdAt;
}
