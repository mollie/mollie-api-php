<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Resources\DisputeDefense;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Submit a defense for a dispute.
 *
 * @see https://docs.mollie.com/reference/create-defense
 */
class CreateDisputeDefenseRequest extends ResourceHydratableRequest implements HasPayload, SupportsTestmodeInQuery
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::POST;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = DisputeDefense::class;

    private string $disputeId;

    private array $evidence;

    private ?string $description;

    public function __construct(
        string $disputeId,
        array $evidence,
        ?string $description = null
    ) {
        $this->disputeId = $disputeId;
        $this->evidence = $evidence;
        $this->description = $description;
    }

    protected function defaultPayload(): array
    {
        return [
            'evidence' => $this->evidence,
            'description' => $this->description,
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "disputes/{$this->disputeId}/defenses";
    }
}
