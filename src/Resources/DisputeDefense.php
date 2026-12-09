<?php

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
     * Who submitted the defense: 'customer', 'payment-method' or 'me'.
     *
     * @var string|null
     */
    public $submitter;

    /**
     * @see DisputeDefenseStatus
     *
     * @var string
     */
    public $status;

    /**
     * @var string|null
     */
    public $description;

    /**
     * The evidence files attached to the defense.
     *
     * @var array|null
     */
    public $evidence;
}
