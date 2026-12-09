<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Resources\InvoiceTemplate;
use Mollie\Api\Types\Method;

/**
 * Retrieve an invoice template.
 *
 * @see https://docs.mollie.com/reference/get-invoice-template
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\InvoiceTemplate>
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
    protected ?string $hydratableResource = InvoiceTemplate::class;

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
