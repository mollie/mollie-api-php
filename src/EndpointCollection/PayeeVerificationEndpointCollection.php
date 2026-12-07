<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Factories\VerifyPayeeRequestFactory;
use Mollie\Api\Resources\BusinessAccountPayeeVerification;

class PayeeVerificationEndpointCollection extends EndpointCollection
{
    /**
     * Check an IBAN against the name of its account holder.
     *
     * @throws RequestException
     */
    public function verify(array $payload = [], bool $test = false): BusinessAccountPayeeVerification
    {
        $request = VerifyPayeeRequestFactory::new()
            ->withPayload($payload)
            ->create();

        /** @var BusinessAccountPayeeVerification */
        return $this->send($request->test($test));
    }
}
