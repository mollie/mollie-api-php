<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Http\Requests\ListPaymentDisputesRequest;
use Mollie\Api\Resources\DisputeCollection;
use Mollie\Api\Resources\LazyCollection;

class PaymentDisputeEndpointCollection extends EndpointCollection
{
    /**
     * Retrieve a page of disputes of a payment.
     *
     * @throws RequestException
     */
    public function pageForId(string $paymentId, ?string $from = null, ?int $limit = null, bool $test = false): DisputeCollection
    {
        $request = new ListPaymentDisputesRequest($paymentId, $from, $limit);

        /** @var DisputeCollection */
        return $this->send($request->test($test));
    }

    /**
     * Iterate over all disputes of a payment.
     *
     * @param  bool  $iterateBackwards  Set to true for reverse order iteration (default is false).
     */
    public function iteratorForId(string $paymentId, ?string $from = null, ?int $limit = null, bool $test = false, bool $iterateBackwards = false): LazyCollection
    {
        $request = new ListPaymentDisputesRequest($paymentId, $from, $limit);

        return $this->send(
            $request
                ->useIterator()
                ->setIterationDirection($iterateBackwards)
                ->test($test)
        );
    }
}
