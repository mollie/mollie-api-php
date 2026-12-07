<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Resources\InvoiceTemplate;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Create an invoice template.
 *
 * @see https://docs.mollie.com/reference/create-invoice-template
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\InvoiceTemplate>
 */
class CreateInvoiceTemplateRequest extends ResourceHydratableRequest implements HasPayload
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::POST;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = InvoiceTemplate::class;

    public function __construct(
        private string $name,
        private string $locale,
        private array $deliveryMethods,
        private ?string $memo = null,
    ) {
    }

    protected function defaultPayload(): array
    {
        return [
            'name' => $this->name,
            'locale' => $this->locale,
            'deliveryMethods' => $this->deliveryMethods,
            'memo' => $this->memo,
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return 'connect/invoice-templates';
    }
}
