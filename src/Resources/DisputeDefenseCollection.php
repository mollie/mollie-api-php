<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

/**
 * @extends CursorCollection<\Mollie\Api\Resources\DisputeDefense>
 */
class DisputeDefenseCollection extends CursorCollection
{
    /**
     * The name of the collection resource in Mollie's API.
     */
    public static string $collectionName = 'disputeDefenses';

    /**
     * Resource class name.
     */
    public static string $resource = DisputeDefense::class;
}
