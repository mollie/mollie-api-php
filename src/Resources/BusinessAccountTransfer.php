<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

use Mollie\Api\Contracts\Arrayable;
use Mollie\Api\Contracts\RetainsRawAttributes;
use Mollie\Api\Http\Data\Money;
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

    public ?string $businessAccountTransactionId = null;

    /**
     * The scheme, such as 'sepa-credit-inst'.
     *
     * @var \stdClass|null
     */
    public $transferScheme;

    public ?string $creditDebitIndicator = null;

    public BusinessAccountTransferStatus|string $status;

    public ?array $statusHistory = null;

    /**
     * @var \stdClass|null
     */
    public $statusReason;

    /**
     * @var \stdClass|null
     */
    public $metadata;

    public string $createdAt;
}
