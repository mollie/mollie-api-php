<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Http\Request;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Request a report. Mollie answers 202 Accepted without a body.
 *
 * @see https://docs.mollie.com/reference/create-report
 */
class CreateReportRequest extends Request implements HasPayload
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::POST;

    private string $reportType;

    private string $fromDate;

    private string $untilDate;

    public function __construct(
        string $reportType,
        string $fromDate,
        string $untilDate
    ) {
        $this->reportType = $reportType;
        $this->fromDate = $fromDate;
        $this->untilDate = $untilDate;
    }

    protected function defaultPayload(): array
    {
        return [
            'reportType' => $this->reportType,
            'fromDate' => $this->fromDate,
            'untilDate' => $this->untilDate,
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return 'reports';
    }
}
