<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

/**
 * A match or return requested for an unmatched credit transfer. In private beta at Mollie; the API may still change.
 *
 * @see https://docs.mollie.com/reference/match-unmatched-credit-transfer
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class UnmatchedCreditTransferAction extends BaseResource
{
    public string $id;

    public ?string $unmatchedCreditTransferId = null;

    /**
     * 'match' or 'return'.
     */
    public ?string $action = null;

    public ?string $status = null;

    public string $createdAt;

    /**
     * @var \stdClass|null
     */
    public $details;
}
