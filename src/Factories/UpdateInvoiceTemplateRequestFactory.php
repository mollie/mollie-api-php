<?php

declare(strict_types=1);

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\UpdateInvoiceTemplateRequest;

class UpdateInvoiceTemplateRequestFactory extends RequestFactory
{
    private string $invoiceTemplateId;

    public function __construct(string $invoiceTemplateId)
    {
        $this->invoiceTemplateId = $invoiceTemplateId;
    }

    public function create(): UpdateInvoiceTemplateRequest
    {
        return new UpdateInvoiceTemplateRequest(
            $this->invoiceTemplateId,
            $this->payload('name'),
            $this->payload('locale'),
            $this->payload('memo'),
            $this->payload('deliveryMethods')
        );
    }
}
