<?php

namespace Mollie\Api\Resources;

use Mollie\Api\Contracts\Arrayable;
use Mollie\Api\Contracts\RetainsRawAttributes;
use Mollie\Api\Traits\HasAnyResourceToArray;
use Mollie\Api\Traits\HasMode;
use Mollie\Api\Types\BusinessAccountTransferStatus;

/**
 * A transfer from a business account.
 *
 * @see https://docs.mollie.com/reference/get-transfer
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class BusinessAccountTransfer extends BaseResource implements Arrayable, RetainsRawAttributes
{
    use HasAnyResourceToArray;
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
    public $debtorIban;

    /**
     * @var \stdClass|null
     */
    public $debtor;

    /**
     * @var \stdClass|null
     */
    public $creditor;

    /**
     * @var \stdClass
     */
    public $amount;

    /**
     * @var string|null
     */
    public $description;

    /**
     * @var string|null
     */
    public $businessAccountTransactionId;

    /**
     * The scheme, such as 'sepa-credit-inst'.
     *
     * @var \stdClass|null
     */
    public $transferScheme;

    /**
     * @var string|null
     */
    public $creditDebitIndicator;

    /**
     * @see BusinessAccountTransferStatus
     *
     * @var string
     */
    public $status;

    /**
     * @var array|null
     */
    public $statusHistory;

    /**
     * @var \stdClass|null
     */
    public $statusReason;

    /**
     * @var \stdClass|null
     */
    public $metadata;

    /**
     * @var string
     */
    public $createdAt;
}
