<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Http\Request;
use Mollie\Api\Types\Method;

/**
 * Delete an invoice template.
 *
 * @see https://docs.mollie.com/reference/delete-invoice-template
 */
class DeleteInvoiceTemplateRequest extends Request
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::DELETE;

    private string $invoiceTemplateId;

    public function __construct(
        string $invoiceTemplateId
    ) {
        $this->invoiceTemplateId = $invoiceTemplateId;
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "connect/invoice-templates/{$this->invoiceTemplateId}";
    }
}
