<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Contracts\SupportsTestmodeInPayload;
use Mollie\Api\Http\Data\Money;
use Mollie\Api\Resources\BusinessAccountDraftTransfer;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Create a draft transfer.
 *
 * @see https://docs.mollie.com/reference/create-draft-transfer
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\BusinessAccountDraftTransfer>
 */
class CreateBusinessAccountDraftTransferRequest extends ResourceHydratableRequest implements HasPayload, SupportsTestmodeInPayload
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::POST;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = BusinessAccountDraftTransfer::class;

    public function __construct(
        private string $debtorIban,
        private array $creditor,
        private Money $amount,
        private ?string $description = null,
        private ?string $scheduledExecutionDate = null,
        private ?array $debtor = null,
    ) {
    }

    protected function defaultPayload(): array
    {
        return [
            'debtorIban' => $this->debtorIban,
            'creditor' => $this->creditor,
            'amount' => $this->amount,
            'description' => $this->description,
            'scheduledExecutionDate' => $this->scheduledExecutionDate,
            'debtor' => $this->debtor,
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return 'business-accounts/draft-transfers';
    }
}
