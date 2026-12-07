<?php

namespace Mollie\Api\Resources;

class InvoiceTemplateCollection extends CursorCollection
{
    /**
     * The name of the collection resource in Mollie's API.
     */
    public static string $collectionName = 'invoiceTemplates';

    /**
     * Resource class name.
     */
    public static string $resource = InvoiceTemplate::class;
}
