<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\VerifyPayeeRequest;
use Mollie\Api\Resources\BusinessAccountPayeeVerification;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class PayeeVerificationEndpointCollectionTest extends TestCase
{
    #[Test]
    public function verify(): void
    {
        $client = new MockMollieClient([
            VerifyPayeeRequest::class => MockResponse::ok('business-account-payee-verification'),
        ]);

        $resource = $client->payeeVerifications->verify(['creditorBankAccount' => ['accountHolderName' => 'Jan Jansen', 'format' => 'iban', 'accountNumber' => 'NL02ABNA0123456789']]);

        $this->assertInstanceOf(BusinessAccountPayeeVerification::class, $resource);
        $this->assertSame('match', $resource->verificationResult->outcome);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('POST', $pendingRequest->method());
            $this->assertSame('/v2/business-accounts/payee-verifications', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());
            $this->assertEquals([
                'creditorBankAccount' => [
                    'accountHolderName' => 'Jan Jansen',
                    'format' => 'iban',
                    'accountNumber' => 'NL02ABNA0123456789',
                ],
            ], json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }
}
