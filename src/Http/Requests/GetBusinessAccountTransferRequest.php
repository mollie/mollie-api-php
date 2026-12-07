<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\BusinessAccountTransfer;
use Mollie\Api\Types\Method;

/**
 * Retrieve a business account transfer.
 *
 * @see https://docs.mollie.com/reference/get-transfer
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\BusinessAccountTransfer>
 */
class GetBusinessAccountTransferRequest extends ResourceHydratableRequest implements SupportsTestmodeInQuery
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::GET;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = BusinessAccountTransfer::class;

    public function __construct(
        private string $transferId,
    ) {
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "business-accounts/transfers/{$this->transferId}";
    }
}
