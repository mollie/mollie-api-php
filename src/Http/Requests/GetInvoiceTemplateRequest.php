<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Resources\InvoiceTemplate;
use Mollie\Api\Types\Method;

/**
 * Retrieve an invoice template.
 *
 * @see https://docs.mollie.com/reference/get-invoice-template
 */
class GetInvoiceTemplateRequest extends ResourceHydratableRequest
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::GET;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = InvoiceTemplate::class;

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
