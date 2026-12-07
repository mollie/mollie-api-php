<?php

namespace Mollie\Api\Resources;

class FileCollection extends CursorCollection
{
    /**
     * The name of the collection resource in Mollie's API.
     */
    public static string $collectionName = 'files';

    /**
     * Resource class name.
     */
    public static string $resource = File::class;
}
