<?php

namespace Mollie\Api\Resources;

class BusinessAccountDraftTransferCollection extends CursorCollection
{
    /**
     * The name of the collection resource in Mollie's API.
     */
    public static string $collectionName = 'draft_transfers';

    /**
     * Resource class name.
     */
    public static string $resource = BusinessAccountDraftTransfer::class;
}
