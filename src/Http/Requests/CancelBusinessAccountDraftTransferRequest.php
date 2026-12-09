<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Contracts\SupportsTestmodeInPayload;
use Mollie\Api\Resources\BusinessAccountDraftTransfer;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Cancel a draft transfer.
 *
 * @see https://docs.mollie.com/reference/cancel-draft-transfer
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\BusinessAccountDraftTransfer>
 */
class CancelBusinessAccountDraftTransferRequest extends ResourceHydratableRequest implements HasPayload, SupportsTestmodeInPayload
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::DELETE;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = BusinessAccountDraftTransfer::class;

    public function __construct(
        private string $draftTransferId,
    ) {
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "business-accounts/draft-transfers/{$this->draftTransferId}";
    }
}
