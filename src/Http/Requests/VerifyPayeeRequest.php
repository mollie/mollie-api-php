<?php

declare(strict_types=1);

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
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\BusinessAccountPayeeVerification>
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
    protected ?string $hydratableResource = BusinessAccountPayeeVerification::class;

    public function __construct(
        private array $creditorBankAccount,
    ) {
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
