<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

/**
 * @extends CursorCollection<\Mollie\Api\Resources\UnmatchedCreditTransfer>
 */
class UnmatchedCreditTransferCollection extends CursorCollection
{
    /**
     * The name of the collection resource in Mollie's API.
     */
    public static string $collectionName = 'unmatched-credit-transfers';

    /**
     * Resource class name.
     */
    public static string $resource = UnmatchedCreditTransfer::class;
}
