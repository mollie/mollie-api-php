<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

use Mollie\Api\Contracts\Arrayable;
use Mollie\Api\Contracts\RetainsRawAttributes;
use Mollie\Api\Http\Data\Money;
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

    public string $id;

    /**
     * 'live' or 'test'.
     */
    public ?string $mode = null;

    public string $createdAt;

    /**
     * The time of the latest accepted update to the dispute.
     */
    public ?string $updatedAt = null;

    /**
     * The deadline for responding to the dispute.
     */
    public ?string $responseDueBefore = null;

    /**
     * The reason code and description from the payment method provider.
     *
     * @var \stdClass|null
     */
    public $reason;

    public DisputeStatus|string $status;

    public Money $amount;

    public ?string $paymentId = null;
}
