<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\DisputeDefense;
use Mollie\Api\Types\Method;

/**
 * Retrieve a dispute defense.
 *
 * @see https://docs.mollie.com/reference/get-defense
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\DisputeDefense>
 */
class GetDisputeDefenseRequest extends ResourceHydratableRequest implements SupportsTestmodeInQuery
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::GET;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = DisputeDefense::class;

    public function __construct(
        private string $disputeId,
        private string $defenseId,
    ) {
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "disputes/{$this->disputeId}/defenses/{$this->defenseId}";
    }
}
