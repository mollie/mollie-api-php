<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Factories\ListDisputesRequestFactory;
use Mollie\Api\Http\Requests\CreateDisputeResolutionRequest;
use Mollie\Api\Http\Requests\GetDisputeRequest;
use Mollie\Api\Resources\Dispute;
use Mollie\Api\Resources\DisputeCollection;
use Mollie\Api\Resources\LazyCollection;
use Mollie\Api\Utils\Utility;

class DisputeEndpointCollection extends EndpointCollection
{
    /**
     * Retrieve a page of disputes.
     *
     * @throws RequestException
     */
    public function page(?string $from = null, ?int $limit = null, array $filters = []): DisputeCollection
    {
        $testmode = Utility::extractBool($filters, 'testmode', false);

        $request = ListDisputesRequestFactory::new()
            ->withQuery([
                'from' => $from,
                'limit' => $limit,
                'filters' => $filters,
            ])
            ->create();

        /** @var DisputeCollection */
        return $this->send($request->test($testmode));
    }

    /**
     * Iterate over all disputes.
     *
     * @param  bool  $iterateBackwards  Set to true for reverse order iteration (default is false).
     */
    public function iterator(?string $from = null, ?int $limit = null, array $filters = [], bool $iterateBackwards = false): LazyCollection
    {
        $testmode = Utility::extractBool($filters, 'testmode', false);

        $request = ListDisputesRequestFactory::new()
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

    /**
     * Retrieve a dispute.
     *
     * @throws RequestException
     */
    public function get(string $disputeId, ?string $embed = null, bool $test = false): Dispute
    {
        /** @var Dispute */
        return $this->send((new GetDisputeRequest($disputeId, $embed))->test($test));
    }

    /**
     * Accept the loss of a dispute. This is irreversible.
     *
     * @throws RequestException
     */
    public function acceptLoss(string $disputeId, bool $test = false): void
    {
        $this->send((new CreateDisputeResolutionRequest($disputeId, 'loss-accepted'))->test($test));
    }
}
