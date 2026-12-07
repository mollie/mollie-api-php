<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Resources\InvoiceTemplate;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Create an invoice template.
 *
 * @see https://docs.mollie.com/reference/create-invoice-template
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
    protected $hydratableResource = InvoiceTemplate::class;

    private string $name;

    private string $locale;

    private array $deliveryMethods;

    private ?string $memo;

    public function __construct(
        string $name,
        string $locale,
        array $deliveryMethods,
        ?string $memo = null
    ) {
        $this->name = $name;
        $this->locale = $locale;
        $this->deliveryMethods = $deliveryMethods;
        $this->memo = $memo;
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
