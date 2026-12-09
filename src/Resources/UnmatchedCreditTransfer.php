<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

use Mollie\Api\Contracts\Arrayable;
use Mollie\Api\Contracts\RetainsRawAttributes;
use Mollie\Api\Http\Data\Money;
use Mollie\Api\Traits\HasAnyResourceToArray;
use Mollie\Api\Types\UnmatchedCreditTransferStatus;

/**
 * A bank transfer Mollie received but could not match to a payment. In private beta at Mollie; the API may still change.
 *
 * @see https://docs.mollie.com/reference/get-unmatched-credit-transfer
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class UnmatchedCreditTransfer extends BaseResource implements Arrayable, RetainsRawAttributes
{
    use HasAnyResourceToArray;

    public string $id;

    public ?string $profileId = null;

    public Money $amount;

    /**
     * The account the money came from.
     *
     * @var \stdClass|null
     */
    public $source;

    /**
     * @var \stdClass|null
     */
    public $remittanceInformation;

    public UnmatchedCreditTransferStatus|string $status;

    public string $createdAt;

    public ?string $expiresAt = null;

    public ?array $paymentIds = null;
}
