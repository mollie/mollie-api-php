<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Contracts\SupportsTestmodeInPayload;
use Mollie\Api\Resources\BusinessAccountPayeeVerification;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Verify a payee before transferring money to them.
 *
 * @see https://docs.mollie.com/reference/verify-payee
 */
class VerifyPayeeRequest extends ResourceHydratableRequest implements HasPayload, SupportsTestmodeInPayload
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::POST;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = BusinessAccountPayeeVerification::class;

    private array $creditorBankAccount;

    public function __construct(
        array $creditorBankAccount
    ) {
        $this->creditorBankAccount = $creditorBankAccount;
    }

    protected function defaultPayload(): array
    {
        return [
            'creditorBankAccount' => $this->creditorBankAccount,
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return 'business-accounts/payee-verifications';
    }
}
