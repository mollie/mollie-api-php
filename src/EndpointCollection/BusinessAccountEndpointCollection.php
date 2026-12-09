<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Factories\CreateBusinessAccountRequestFactory;
use Mollie\Api\Factories\ListBusinessAccountsRequestFactory;
use Mollie\Api\Http\Requests\GetBusinessAccountRequest;
use Mollie\Api\Resources\BusinessAccount;
use Mollie\Api\Resources\BusinessAccountCollection;
use Mollie\Api\Resources\LazyCollection;
use Mollie\Api\Utils\Utility;

class BusinessAccountEndpointCollection extends EndpointCollection
{
    /**
     * Create a business account.
     *
     * @throws RequestException
     */
    public function create(array $payload = [], bool $test = false): BusinessAccount
    {
        $request = CreateBusinessAccountRequestFactory::new()
            ->withPayload($payload)
            ->create();

        /** @var BusinessAccount */
        return $this->send($request->test($test));
    }

    /**
     * Retrieve a business account.
     *
     * @throws RequestException
     */
    public function get(string $businessAccountId, bool $test = false): BusinessAccount
    {
        /** @var BusinessAccount */
        return $this->send((new GetBusinessAccountRequest($businessAccountId))->test($test));
    }

    /**
     * Retrieve a page of business accounts.
     *
     * @throws RequestException
     */
    public function page(?string $from = null, ?int $limit = null, array $filters = []): BusinessAccountCollection
    {
        $testmode = Utility::extractBool($filters, 'testmode', false);

        $request = ListBusinessAccountsRequestFactory::new()
            ->withQuery([
                'from' => $from,
                'limit' => $limit,
                'filters' => $filters,
            ])
            ->create();

        /** @var BusinessAccountCollection */
        return $this->send($request->test($testmode));
    }

    /**
     * Iterate over all business accounts.
     *
     * @param  bool  $iterateBackwards  Set to true for reverse order iteration (default is false).
     */
    public function iterator(?string $from = null, ?int $limit = null, array $filters = [], bool $iterateBackwards = false): LazyCollection
    {
        $testmode = Utility::extractBool($filters, 'testmode', false);

        $request = ListBusinessAccountsRequestFactory::new()
            ->withQuery([
                'from' => $from,
                'limit' => $limit,
                'filters' => $filters,
            ])
            ->create();

        return $this->send(
            $request
                ->useIterator()
                ->setIterationDirection($iterateBackwards)
                ->test($testmode)
        );
    }
}
