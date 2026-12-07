<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Contracts\SupportsTestmodeInQuery;
use Mollie\Api\Http\Request;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Resolve a dispute, such as by accepting the loss.
 *
 * @see https://docs.mollie.com/reference/create-dispute-resolution
 */
class CreateDisputeResolutionRequest extends Request implements HasPayload, SupportsTestmodeInQuery
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::POST;

    public function __construct(
        private string $disputeId,
        private string $type,
    ) {
    }

    protected function defaultPayload(): array
    {
        return [
            'type' => $this->type,
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "disputes/{$this->disputeId}/resolutions";
    }
}
