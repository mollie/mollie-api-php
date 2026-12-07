<?php

namespace Mollie\Api\Resources;

class BusinessAccountTransactionCollection extends CursorCollection
{
    /**
     * The name of the collection resource in Mollie's API.
     */
    public static string $collectionName = 'transactions';

    /**
     * Resource class name.
     */
    public static string $resource = BusinessAccountTransaction::class;
}
