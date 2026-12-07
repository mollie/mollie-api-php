<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Resources\Report;
use Mollie\Api\Types\Method;

/**
 * Retrieve a report.
 *
 * @see https://docs.mollie.com/reference/get-report
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\Report>
 */
class GetReportRequest extends ResourceHydratableRequest
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::GET;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = Report::class;

    public function __construct(
        private string $reportId,
    ) {
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "reports/{$this->reportId}";
    }
}
