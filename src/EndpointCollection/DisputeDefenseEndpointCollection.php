<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Factories\CreateDisputeDefenseRequestFactory;
use Mollie\Api\Http\Requests\GetDisputeDefenseRequest;
use Mollie\Api\Http\Requests\ListDisputeDefensesRequest;
use Mollie\Api\Resources\DisputeDefense;
use Mollie\Api\Resources\DisputeDefenseCollection;
use Mollie\Api\Resources\LazyCollection;

class DisputeDefenseEndpointCollection extends EndpointCollection
{
    /**
     * Submit a defense for a dispute.
     *
     * @throws RequestException
     */
    public function createForId(string $disputeId, array $payload = [], bool $test = false): DisputeDefense
    {
        $request = CreateDisputeDefenseRequestFactory::new($disputeId)
            ->withPayload($payload)
            ->create();

        /** @var DisputeDefense */
        return $this->send($request->test($test));
    }

    /**
     * Retrieve a defense of a dispute.
     *
     * @throws RequestException
     */
    public function getForId(string $disputeId, string $defenseId, bool $test = false): DisputeDefense
    {
        /** @var DisputeDefense */
        return $this->send((new GetDisputeDefenseRequest($disputeId, $defenseId))->test($test));
    }

    /**
     * Retrieve a page of defenses of a dispute.
     *
     * @throws RequestException
     */
    public function pageForId(string $disputeId, ?string $from = null, ?int $limit = null, bool $test = false): DisputeDefenseCollection
    {
        $request = new ListDisputeDefensesRequest($disputeId, $from, $limit);

        /** @var DisputeDefenseCollection */
        return $this->send($request->test($test));
    }

    /**
     * Iterate over all defenses of a dispute.
     *
     * @param  bool  $iterateBackwards  Set to true for reverse order iteration (default is false).
     */
    public function iteratorForId(string $disputeId, ?string $from = null, ?int $limit = null, bool $test = false, bool $iterateBackwards = false): LazyCollection
    {
        $request = new ListDisputeDefensesRequest($disputeId, $from, $limit);

        return $this->send(
            $request
                ->useIterator()
                ->setIterationDirection($iterateBackwards)
                ->test($test)
        );
    }
}
