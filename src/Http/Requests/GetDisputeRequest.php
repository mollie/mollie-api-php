<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\Dispute;
use Mollie\Api\Types\Method;

/**
 * Retrieve a dispute.
 *
 * @see https://docs.mollie.com/reference/get-dispute
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\Dispute>
 */
class GetDisputeRequest extends ResourceHydratableRequest implements SupportsTestmodeInQuery
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::GET;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = Dispute::class;

    public function __construct(
        private string $disputeId,
        private ?string $embed = null,
    ) {
    }

    protected function defaultQuery(): array
    {
        return [
            'embed' => $this->embed,
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "disputes/{$this->disputeId}";
    }
}
