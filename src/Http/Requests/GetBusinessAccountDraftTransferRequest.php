<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\BusinessAccountDraftTransfer;
use Mollie\Api\Types\Method;

/**
 * Retrieve a draft transfer.
 *
 * @see https://docs.mollie.com/reference/get-draft-transfer
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\BusinessAccountDraftTransfer>
 */
class GetBusinessAccountDraftTransferRequest extends ResourceHydratableRequest implements SupportsTestmodeInQuery
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::GET;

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
