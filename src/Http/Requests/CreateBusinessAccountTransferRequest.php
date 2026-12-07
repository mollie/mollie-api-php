<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Contracts\SupportsTestmodeInPayload;
use Mollie\Api\Http\Data\Money;
use Mollie\Api\Resources\BusinessAccountTransfer;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Create a transfer from a business account.
 *
 * @see https://docs.mollie.com/reference/create-transfer
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\BusinessAccountTransfer>
 */
class CreateBusinessAccountTransferRequest extends ResourceHydratableRequest implements HasPayload, SupportsTestmodeInPayload
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::POST;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = BusinessAccountTransfer::class;

    public function __construct(
        private string $debtorIban,
        private array $creditor,
        private Money $amount,
        private array $transferScheme,
        private ?string $description = null,
        private $metadata = null,
    ) {
    }

    protected function defaultPayload(): array
    {
        return [
            'debtorIban' => $this->debtorIban,
            'creditor' => $this->creditor,
            'amount' => $this->amount,
            'transferScheme' => $this->transferScheme,
            'description' => $this->description,
            'metadata' => $this->metadata,
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return 'business-accounts/transfers';
    }
}
