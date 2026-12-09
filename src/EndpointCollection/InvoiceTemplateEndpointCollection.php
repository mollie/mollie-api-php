<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Factories\CreateInvoiceTemplateRequestFactory;
use Mollie\Api\Factories\UpdateInvoiceTemplateRequestFactory;
use Mollie\Api\Http\Requests\DeleteInvoiceTemplateRequest;
use Mollie\Api\Http\Requests\GetInvoiceTemplateRequest;
use Mollie\Api\Http\Requests\ListInvoiceTemplatesRequest;
use Mollie\Api\Resources\InvoiceTemplate;
use Mollie\Api\Resources\InvoiceTemplateCollection;
use Mollie\Api\Resources\LazyCollection;

class InvoiceTemplateEndpointCollection extends EndpointCollection
{
    /**
     * Create an invoice template.
     *
     * @throws RequestException
     */
    public function create(array $payload = []): InvoiceTemplate
    {
        $request = CreateInvoiceTemplateRequestFactory::new()
            ->withPayload($payload)
            ->create();

        /** @var InvoiceTemplate */
        return $this->send($request);
    }

    /**
     * Retrieve an invoice template.
     *
     * @throws RequestException
     */
    public function get(string $invoiceTemplateId): InvoiceTemplate
    {
        /** @var InvoiceTemplate */
        return $this->send(new GetInvoiceTemplateRequest($invoiceTemplateId));
    }

    /**
     * Update an invoice template.
     *
     * @throws RequestException
     */
    public function update(string $invoiceTemplateId, array $payload = []): void
    {
        $request = UpdateInvoiceTemplateRequestFactory::new($invoiceTemplateId)
            ->withPayload($payload)
            ->create();

        $this->send($request);
    }

    /**
     * Delete an invoice template.
     *
     * @throws RequestException
     */
    public function delete(string $invoiceTemplateId): void
    {
        $this->send(new DeleteInvoiceTemplateRequest($invoiceTemplateId));
    }

    /**
     * Retrieve a page of invoice templates.
     *
     * @throws RequestException
     */
    public function page(?string $from = null, ?int $limit = null): InvoiceTemplateCollection
    {
        $request = new ListInvoiceTemplatesRequest($from, $limit);

        /** @var InvoiceTemplateCollection */
        return $this->send($request);
    }

    /**
     * Iterate over all invoice templates.
     *
     * @param  bool  $iterateBackwards  Set to true for reverse order iteration (default is false).
     */
    public function iterator(?string $from = null, ?int $limit = null, bool $iterateBackwards = false): LazyCollection
    {
        $request = new ListInvoiceTemplatesRequest($from, $limit);

        return $this->send(
            $request
                ->useIterator()
                ->setIterationDirection($iterateBackwards)
        );
    }
}
