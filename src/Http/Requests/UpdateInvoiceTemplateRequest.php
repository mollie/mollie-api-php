<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Http\Request;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Update an invoice template.
 *
 * @see https://docs.mollie.com/reference/update-invoice-template
 */
class UpdateInvoiceTemplateRequest extends Request implements HasPayload
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::PATCH;

    private string $invoiceTemplateId;

    private ?string $name;

    private ?string $locale;

    private ?string $memo;

    private ?array $deliveryMethods;

    public function __construct(
        string $invoiceTemplateId,
        ?string $name = null,
        ?string $locale = null,
        ?string $memo = null,
        ?array $deliveryMethods = null
    ) {
        $this->invoiceTemplateId = $invoiceTemplateId;
        $this->name = $name;
        $this->locale = $locale;
        $this->memo = $memo;
        $this->deliveryMethods = $deliveryMethods;
    }

    protected function defaultPayload(): array
    {
        return [
            'name' => $this->name,
            'locale' => $this->locale,
            'memo' => $this->memo,
            'deliveryMethods' => $this->deliveryMethods,
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "connect/invoice-templates/{$this->invoiceTemplateId}";
    }
}
