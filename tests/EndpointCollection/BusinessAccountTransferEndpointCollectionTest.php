<?php

declare(strict_types=1);

namespace Tests\EndpointCollection;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\CreateBusinessAccountTransferRequest;
use Mollie\Api\Http\Requests\GetBusinessAccountTransferRequest;
use Mollie\Api\Resources\BusinessAccountTransfer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class BusinessAccountTransferEndpointCollectionTest extends TestCase
{
    #[Test]
    public function create(): void
    {
        $client = new MockMollieClient([
            CreateBusinessAccountTransferRequest::class => MockResponse::created('business-account-transfer'),
        ]);

        $resource = $client->businessAccountTransfers->create(['debtorIban' => 'NL55MLLE0123456789', 'creditor' => ['fullName' => 'Jan Jansen', 'account' => ['iban' => 'NL02ABNA0123456789']], 'amount' => ['currency' => 'EUR', 'value' => '100.00'], 'transferScheme' => ['type' => 'sepa-credit-inst'], 'description' => 'Invoice 12345']);

        $this->assertInstanceOf(BusinessAccountTransfer::class, $resource);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('POST', $pendingRequest->method());
            $this->assertSame('/v2/business-accounts/transfers', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());
            $this->assertEquals([
                'debtorIban' => 'NL55MLLE0123456789',
                'creditor' => [
                    'fullName' => 'Jan Jansen',
                    'account' => [
                        'iban' => 'NL02ABNA0123456789',
                    ],
                ],
                'amount' => [
                    'currency' => 'EUR',
                    'value' => '100.00',
                ],
                'transferScheme' => [
                    'type' => 'sepa-credit-inst',
                ],
                'description' => 'Invoice 12345',
            ], json_decode((string) $pendingRequest->payload(), true));

            return true;
        });
    }

    #[Test]
    public function get(): void
    {
        $client = new MockMollieClient([
            GetBusinessAccountTransferRequest::class => MockResponse::ok('business-account-transfer'),
        ]);

        $resource = $client->businessAccountTransfers->get('batrf_1');

        $this->assertInstanceOf(BusinessAccountTransfer::class, $resource);
        $this->assertSame('Mollie B.V.', $resource->debtor->fullName);

        $client->assertSent(function (PendingRequest $pendingRequest) {
            $this->assertSame('GET', $pendingRequest->method());
            $this->assertSame('/v2/business-accounts/transfers/batrf_1', $pendingRequest->getUri()->getPath());
            $this->assertSame('', $pendingRequest->getUri()->getQuery());

            return true;
        });
    }
}
