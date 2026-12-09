<?php

namespace Mollie\Api\Resources;

class DisputeCollection extends CursorCollection
{
    /**
     * The name of the collection resource in Mollie's API.
     */
    public static string $collectionName = 'disputes';

    /**
     * Resource class name.
     */
    public static string $resource = Dispute::class;
}
