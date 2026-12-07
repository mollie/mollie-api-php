<?php

namespace Mollie\Api\Resources;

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
