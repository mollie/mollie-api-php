<?php

declare(strict_types=1);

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

    public function __construct(
        private string $invoiceTemplateId,
        private ?string $name = null,
        private ?string $locale = null,
        private ?string $memo = null,
        private ?array $deliveryMethods = null,
    ) {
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
