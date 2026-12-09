<?php

namespace Mollie\Api\Resources;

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

    /**
     * @var string
     */
    public $id;

    /**
     * 'live' or 'test'.
     *
     * @var string|null
     */
    public $mode;

    /**
     * @var string|null
     */
    public $businessAccountId;

    /**
     * 'credit' or 'debit'.
     *
     * @var string|null
     */
    public $creditDebitIndicator;

    /**
     * @var string|null
     */
    public $type;

    /**
     * @var \stdClass
     */
    public $amount;

    /**
     * @var string|null
     */
    public $description;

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

    /**
     * @var string|null
     */
    public $processedAt;

    /**
     * @var string
     */
    public $createdAt;
}
