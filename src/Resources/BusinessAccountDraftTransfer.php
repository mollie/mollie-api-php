<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

use Mollie\Api\Contracts\Arrayable;
use Mollie\Api\Contracts\RetainsRawAttributes;
use Mollie\Api\Http\Data\Money;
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

    public string $id;

    /**
     * 'live' or 'test'.
     */
    public ?string $mode = null;

    public ?string $debtorIban = null;

    /**
     * @var \stdClass|null
     */
    public $debtor;

    /**
     * @var \stdClass|null
     */
    public $creditor;

    public Money $amount;

    public ?string $description = null;

    public ?string $scheduledExecutionDate = null;

    public BusinessAccountDraftTransferStatus|string $status;

    /**
     * @var \stdClass|null
     */
    public $statusReason;

    public string $createdAt;

    public ?string $approvedAt = null;

    public ?string $declinedAt = null;

    public ?string $deletedAt = null;
}
