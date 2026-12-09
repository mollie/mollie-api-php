<?php

namespace Mollie\Api\Resources;

use Mollie\Api\Contracts\Arrayable;
use Mollie\Api\Contracts\RetainsRawAttributes;
use Mollie\Api\Traits\HasAnyResourceToArray;
use Mollie\Api\Traits\HasMode;
use Mollie\Api\Types\DisputeStatus;

/**
 * A dispute raised against a payment. In private beta at Mollie; the API may still change.
 *
 * @see https://docs.mollie.com/reference/get-dispute
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class Dispute extends BaseResource implements Arrayable, RetainsRawAttributes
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
     * @var string
     */
    public $createdAt;

    /**
     * The time of the latest accepted update to the dispute.
     *
     * @var string|null
     */
    public $updatedAt;

    /**
     * The deadline for responding to the dispute.
     *
     * @var string|null
     */
    public $responseDueBefore;

    /**
     * The reason code and description from the payment method provider.
     *
     * @var \stdClass|null
     */
    public $reason;

    /**
     * @see DisputeStatus
     *
     * @var string
     */
    public $status;

    /**
     * @var \stdClass
     */
    public $amount;

    /**
     * @var string|null
     */
    public $paymentId;
}
