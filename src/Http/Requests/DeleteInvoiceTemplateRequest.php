<?php

declare(strict_types=1);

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

    public function __construct(
        private string $invoiceTemplateId,
    ) {
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "connect/invoice-templates/{$this->invoiceTemplateId}";
    }
}
