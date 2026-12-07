<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Factories\CreateReportRequestFactory;
use Mollie\Api\Http\Requests\GetReportRequest;
use Mollie\Api\Resources\Report;

class ReportEndpointCollection extends EndpointCollection
{
    /**
     * Request a report. The report is generated asynchronously; a report.completed webhook event announces it.
     *
     * @throws RequestException
     */
    public function create(array $payload = []): void
    {
        $request = CreateReportRequestFactory::new()
            ->withPayload($payload)
            ->create();

        $this->send($request);
    }

    /**
     * Retrieve a report.
     *
     * @throws RequestException
     */
    public function get(string $reportId): Report
    {
        /** @var Report */
        return $this->send(new GetReportRequest($reportId));
    }
}
