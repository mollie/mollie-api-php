<?php

declare(strict_types=1);

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\CreateReportRequest;

class CreateReportRequestFactory extends RequestFactory
{
    public function create(): CreateReportRequest
    {
        return new CreateReportRequest(
            $this->payload('reportType'),
            $this->payload('fromDate'),
            $this->payload('untilDate')
        );
    }
}
