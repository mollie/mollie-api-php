<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Http\Requests\GetUnmatchedCreditTransferRequest;
use Mollie\Api\Http\Requests\ListUnmatchedCreditTransfersRequest;
use Mollie\Api\Http\Requests\MatchUnmatchedCreditTransferRequest;
use Mollie\Api\Http\Requests\ReturnUnmatchedCreditTransferRequest;
use Mollie\Api\Resources\LazyCollection;
use Mollie\Api\Resources\UnmatchedCreditTransfer;
use Mollie\Api\Resources\UnmatchedCreditTransferAction;
use Mollie\Api\Resources\UnmatchedCreditTransferCollection;

class UnmatchedCreditTransferEndpointCollection extends EndpointCollection
{
    /**
     * Retrieve an unmatched credit transfer.
     *
     * @throws RequestException
     */
    public function get(string $unmatchedCreditTransferId): UnmatchedCreditTransfer
    {
        /** @var UnmatchedCreditTransfer */
        return $this->send(new GetUnmatchedCreditTransferRequest($unmatchedCreditTransferId));
    }

    /**
     * Match an unmatched credit transfer to one or more payments.
     *
     * @throws RequestException
     */
    public function match(string $unmatchedCreditTransferId, array $paymentIds): UnmatchedCreditTransferAction
    {
        /** @var UnmatchedCreditTransferAction */
        return $this->send(new MatchUnmatchedCreditTransferRequest($unmatchedCreditTransferId, $paymentIds));
    }

    /**
     * Return an unmatched credit transfer to its sender.
     *
     * @throws RequestException
     */
    public function returnToSender(string $unmatchedCreditTransferId): UnmatchedCreditTransferAction
    {
        /** @var UnmatchedCreditTransferAction */
        return $this->send(new ReturnUnmatchedCreditTransferRequest($unmatchedCreditTransferId));
    }

    /**
     * Retrieve a page of unmatched credit transfers.
     *
     * @throws RequestException
     */
    public function page(?string $from = null, ?int $limit = null): UnmatchedCreditTransferCollection
    {
        $request = new ListUnmatchedCreditTransfersRequest($from, $limit);

        /** @var UnmatchedCreditTransferCollection */
        return $this->send($request);
    }

    /**
     * Iterate over all unmatched credit transfers.
     *
     * @param  bool  $iterateBackwards  Set to true for reverse order iteration (default is false).
     */
    public function iterator(?string $from = null, ?int $limit = null, bool $iterateBackwards = false): LazyCollection
    {
        $request = new ListUnmatchedCreditTransfersRequest($from, $limit);

        return $this->send(
            $request
                ->useIterator()
                ->setIterationDirection($iterateBackwards)
        );
    }
}
