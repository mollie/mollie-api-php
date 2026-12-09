<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

use Mollie\Api\Traits\HasMode;
use Mollie\Api\Types\DisputeDefenseStatus;

/**
 * A defense submitted for a dispute. In private beta at Mollie; the API may still change.
 *
 * @see https://docs.mollie.com/reference/get-defense
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class DisputeDefense extends BaseResource
{
    use HasMode;

    public string $id;

    /**
     * 'live' or 'test'.
     */
    public ?string $mode = null;

    public string $createdAt;

    /**
     * Who submitted the defense: 'customer', 'payment-method' or 'me'.
     */
    public ?string $submitter = null;

    public DisputeDefenseStatus|string $status;

    public ?string $description = null;

    /**
     * The evidence files attached to the defense.
     */
    public ?array $evidence = null;
}
