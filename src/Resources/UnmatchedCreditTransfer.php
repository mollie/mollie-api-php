<?php

namespace Mollie\Api\Resources;

use Mollie\Api\Contracts\Arrayable;
use Mollie\Api\Contracts\RetainsRawAttributes;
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

    /**
     * @var string
     */
    public $id;

    /**
     * @var string|null
     */
    public $profileId;

    /**
     * @var \stdClass
     */
    public $amount;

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

    /**
     * @see UnmatchedCreditTransferStatus
     *
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string|null
     */
    public $expiresAt;

    /**
     * @var array|null
     */
    public $paymentIds;
}
