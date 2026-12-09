<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Factories\ListBusinessAccountTransactionsRequestFactory;
use Mollie\Api\Http\Requests\GetBusinessAccountTransactionRequest;
use Mollie\Api\Resources\BusinessAccountTransaction;
use Mollie\Api\Resources\BusinessAccountTransactionCollection;
use Mollie\Api\Resources\LazyCollection;
use Mollie\Api\Utils\Utility;

class BusinessAccountTransactionEndpointCollection extends EndpointCollection
{
    /**
     * Retrieve a transaction of a business account.
     *
     * @throws RequestException
     */
    public function getForId(string $businessAccountId, string $transactionId, bool $test = false): BusinessAccountTransaction
    {
        /** @var BusinessAccountTransaction */
        return $this->send((new GetBusinessAccountTransactionRequest($businessAccountId, $transactionId))->test($test));
    }

    /**
     * Retrieve a page of transactions of a business account.
     *
     * @throws RequestException
     */
    public function pageForId(string $businessAccountId, ?string $from = null, ?int $limit = null, array $filters = []): BusinessAccountTransactionCollection
    {
        $testmode = Utility::extractBool($filters, 'testmode', false);

        $request = ListBusinessAccountTransactionsRequestFactory::new($businessAccountId)
            ->withQuery([
                'from' => $from,
                'limit' => $limit,
                'filters' => $filters,
            ])
            ->create();

        /** @var BusinessAccountTransactionCollection */
        return $this->send($request->test($testmode));
    }

    /**
     * Iterate over all transactions of a business account.
     *
     * @param  bool  $iterateBackwards  Set to true for reverse order iteration (default is false).
     */
    public function iteratorForId(string $businessAccountId, ?string $from = null, ?int $limit = null, array $filters = [], bool $iterateBackwards = false): LazyCollection
    {
        $testmode = Utility::extractBool($filters, 'testmode', false);

        $request = ListBusinessAccountTransactionsRequestFactory::new($businessAccountId)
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
