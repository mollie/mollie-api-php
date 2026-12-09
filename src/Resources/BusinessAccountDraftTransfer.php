<?php

namespace Mollie\Api\Resources;

use Mollie\Api\Contracts\Arrayable;
use Mollie\Api\Contracts\RetainsRawAttributes;
use Mollie\Api\Traits\HasAnyResourceToArray;
use Mollie\Api\Traits\HasMode;
use Mollie\Api\Types\BusinessAccountDraftTransferStatus;

/**
 * A transfer drafted on a business account that waits for approval.
 *
 * @see https://docs.mollie.com/reference/get-draft-transfer
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class BusinessAccountDraftTransfer extends BaseResource implements Arrayable, RetainsRawAttributes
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
    public $scheduledExecutionDate;

    /**
     * @see BusinessAccountDraftTransferStatus
     *
     * @var string
     */
    public $status;

    /**
     * @var \stdClass|null
     */
    public $statusReason;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string|null
     */
    public $approvedAt;

    /**
     * @var string|null
     */
    public $declinedAt;

    /**
     * @var string|null
     */
    public $deletedAt;
}
