<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\Dispute;
use Mollie\Api\Types\Method;

/**
 * Retrieve a dispute.
 *
 * @see https://docs.mollie.com/reference/get-dispute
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
    protected $hydratableResource = Dispute::class;

    private string $disputeId;

    private ?string $embed;

    public function __construct(
        string $disputeId,
        ?string $embed = null
    ) {
        $this->disputeId = $disputeId;
        $this->embed = $embed;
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
