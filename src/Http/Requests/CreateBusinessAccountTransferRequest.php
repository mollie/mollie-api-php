<?php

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
    protected $hydratableResource = BusinessAccountTransfer::class;

    private string $debtorIban;

    private array $creditor;

    private Money $amount;

    private array $transferScheme;

    private ?string $description;

    private $metadata;

    public function __construct(
        string $debtorIban,
        array $creditor,
        Money $amount,
        array $transferScheme,
        ?string $description = null,
        $metadata = null
    ) {
        $this->debtorIban = $debtorIban;
        $this->creditor = $creditor;
        $this->amount = $amount;
        $this->transferScheme = $transferScheme;
        $this->description = $description;
        $this->metadata = $metadata;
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
