<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

/**
 * @extends CursorCollection<\Mollie\Api\Resources\BusinessAccount>
 */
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
