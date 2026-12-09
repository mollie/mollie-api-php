<?php

namespace Mollie\Api\Resources;

class BusinessAccountCollection extends CursorCollection
{
    /**
     * The name of the collection resource in Mollie's API.
     */
    public static string $collectionName = 'businessAccounts';

    /**
     * Resource class name.
     */
    public static string $resource = BusinessAccount::class;
}
