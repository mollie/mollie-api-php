<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Factories\CreateBusinessAccountDraftTransferRequestFactory;
use Mollie\Api\Factories\ListBusinessAccountDraftTransfersRequestFactory;
use Mollie\Api\Http\Requests\CancelBusinessAccountDraftTransferRequest;
use Mollie\Api\Http\Requests\GetBusinessAccountDraftTransferRequest;
use Mollie\Api\Resources\BusinessAccountDraftTransfer;
use Mollie\Api\Resources\BusinessAccountDraftTransferCollection;
use Mollie\Api\Resources\LazyCollection;
use Mollie\Api\Utils\Utility;

class BusinessAccountDraftTransferEndpointCollection extends EndpointCollection
{
    /**
     * Create a draft transfer.
     *
     * @throws RequestException
     */
    public function create(array $payload = [], bool $test = false): BusinessAccountDraftTransfer
    {
        $request = CreateBusinessAccountDraftTransferRequestFactory::new()
            ->withPayload($payload)
            ->create();

        /** @var BusinessAccountDraftTransfer */
        return $this->send($request->test($test));
    }

    /**
     * Retrieve a draft transfer.
     *
     * @throws RequestException
     */
    public function get(string $draftTransferId, bool $test = false): BusinessAccountDraftTransfer
    {
        /** @var BusinessAccountDraftTransfer */
        return $this->send((new GetBusinessAccountDraftTransferRequest($draftTransferId))->test($test));
    }

    /**
     * Cancel a draft transfer.
     *
     * @throws RequestException
     */
    public function cancel(string $draftTransferId, bool $test = false): BusinessAccountDraftTransfer
    {
        /** @var BusinessAccountDraftTransfer */
        return $this->send((new CancelBusinessAccountDraftTransferRequest($draftTransferId))->test($test));
    }

    /**
     * Retrieve a page of draft transfers.
     *
     * @throws RequestException
     */
    public function page(?string $from = null, ?int $limit = null, array $filters = []): BusinessAccountDraftTransferCollection
    {
        $testmode = Utility::extractBool($filters, 'testmode', false);

        $request = ListBusinessAccountDraftTransfersRequestFactory::new()
            ->withQuery([
                'from' => $from,
                'limit' => $limit,
                'filters' => $filters,
            ])
            ->create();

        /** @var BusinessAccountDraftTransferCollection */
        return $this->send($request->test($testmode));
    }

    /**
     * Iterate over all draft transfers.
     *
     * @param  bool  $iterateBackwards  Set to true for reverse order iteration (default is false).
     */
    public function iterator(?string $from = null, ?int $limit = null, array $filters = [], bool $iterateBackwards = false): LazyCollection
    {
        $testmode = Utility::extractBool($filters, 'testmode', false);

        $request = ListBusinessAccountDraftTransfersRequestFactory::new()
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
