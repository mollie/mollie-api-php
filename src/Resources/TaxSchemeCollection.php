<?php

namespace Mollie\Api\Resources;

class TaxSchemeCollection extends CursorCollection
{
    /**
     * The name of the collection resource in Mollie's API.
     */
    public static string $collectionName = 'taxSchemes';

    /**
     * Resource class name.
     */
    public static string $resource = TaxScheme::class;
}
