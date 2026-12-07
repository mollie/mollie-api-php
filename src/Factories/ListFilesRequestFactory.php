<?php

declare(strict_types=1);

namespace Mollie\Api\Factories;

use Mollie\Api\Http\Requests\ListFilesRequest;

class ListFilesRequestFactory extends RequestFactory
{
    public function create(): ListFilesRequest
    {
        return new ListFilesRequest(
            $this->query('from'),
            $this->query('limit'),
            $this->query('purpose')
        );
    }
}
