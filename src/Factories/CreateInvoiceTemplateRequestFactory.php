<?php

declare(strict_types=1);

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\CreateInvoiceTemplateRequest;

class CreateInvoiceTemplateRequestFactory extends RequestFactory
{
    public function create(): CreateInvoiceTemplateRequest
    {
        return new CreateInvoiceTemplateRequest(
            $this->payload('name'),
            $this->payload('locale'),
            $this->payload('deliveryMethods'),
            $this->payload('memo')
        );
    }
}
