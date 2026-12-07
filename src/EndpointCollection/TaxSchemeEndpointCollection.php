<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Factories\CreateTaxSchemeRequestFactory;
use Mollie\Api\Factories\UpdateTaxSchemeRequestFactory;
use Mollie\Api\Http\Requests\DeleteTaxSchemeRequest;
use Mollie\Api\Http\Requests\GetTaxSchemeRequest;
use Mollie\Api\Http\Requests\ListTaxSchemesRequest;
use Mollie\Api\Resources\LazyCollection;
use Mollie\Api\Resources\TaxScheme;
use Mollie\Api\Resources\TaxSchemeCollection;

class TaxSchemeEndpointCollection extends EndpointCollection
{
    /**
     * Create a tax scheme.
     *
     * @throws RequestException
     */
    public function create(array $payload = []): TaxScheme
    {
        $request = CreateTaxSchemeRequestFactory::new()
            ->withPayload($payload)
            ->create();

        /** @var TaxScheme */
        return $this->send($request);
    }

    /**
     * Retrieve a tax scheme.
     *
     * @throws RequestException
     */
    public function get(string $taxSchemeId): TaxScheme
    {
        /** @var TaxScheme */
        return $this->send(new GetTaxSchemeRequest($taxSchemeId));
    }

    /**
     * Update a tax scheme.
     *
     * @throws RequestException
     */
    public function update(string $taxSchemeId, array $payload = []): void
    {
        $request = UpdateTaxSchemeRequestFactory::new($taxSchemeId)
            ->withPayload($payload)
            ->create();

        $this->send($request);
    }

    /**
     * Delete a tax scheme.
     *
     * @throws RequestException
     */
    public function delete(string $taxSchemeId): void
    {
        $this->send(new DeleteTaxSchemeRequest($taxSchemeId));
    }

    /**
     * Retrieve a page of tax schemes.
     *
     * @throws RequestException
     */
    public function page(?string $from = null, ?int $limit = null): TaxSchemeCollection
    {
        $request = new ListTaxSchemesRequest($from, $limit);

        /** @var TaxSchemeCollection */
        return $this->send($request);
    }

    /**
     * Iterate over all tax schemes.
     *
     * @param  bool  $iterateBackwards  Set to true for reverse order iteration (default is false).
     */
    public function iterator(?string $from = null, ?int $limit = null, bool $iterateBackwards = false): LazyCollection
    {
        $request = new ListTaxSchemesRequest($from, $limit);

        return $this->send(
            $request
                ->useIterator()
                ->setIterationDirection($iterateBackwards)
        );
    }
}
