<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Factories\CreateBusinessAccountTransferRequestFactory;
use Mollie\Api\Http\Requests\GetBusinessAccountTransferRequest;
use Mollie\Api\Resources\BusinessAccountTransfer;

class BusinessAccountTransferEndpointCollection extends EndpointCollection
{
    /**
     * Create a transfer from a business account.
     *
     * @throws RequestException
     */
    public function create(array $payload = [], bool $test = false): BusinessAccountTransfer
    {
        $request = CreateBusinessAccountTransferRequestFactory::new()
            ->withPayload($payload)
            ->create();

        /** @var BusinessAccountTransfer */
        return $this->send($request->test($test));
    }

    /**
     * Retrieve a business account transfer.
     *
     * @throws RequestException
     */
    public function get(string $transferId, bool $test = false): BusinessAccountTransfer
    {
        /** @var BusinessAccountTransfer */
        return $this->send((new GetBusinessAccountTransferRequest($transferId))->test($test));
    }
}
