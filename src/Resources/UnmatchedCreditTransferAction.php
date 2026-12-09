<?php

namespace Mollie\Api\Resources;

use Mollie\Api\Contracts\Arrayable;
use Mollie\Api\Contracts\RetainsRawAttributes;
use Mollie\Api\Traits\HasAnyResourceToArray;

/**
 * A match or return requested for an unmatched credit transfer. In private beta at Mollie; the API may still change.
 *
 * @see https://docs.mollie.com/reference/match-unmatched-credit-transfer
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class UnmatchedCreditTransferAction extends BaseResource implements Arrayable, RetainsRawAttributes
{
    use HasAnyResourceToArray;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string|null
     */
    public $unmatchedCreditTransferId;

    /**
     * 'match' or 'return'.
     *
     * @var string|null
     */
    public $action;

    /**
     * @var string|null
     */
    public $status;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var \stdClass|null
     */
    public $details;
}
