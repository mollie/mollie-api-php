<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Resources\File;
use Mollie\Api\Types\Method;

/**
 * Retrieve an uploaded file.
 *
 * @see https://docs.mollie.com/reference/get-file
 *
 * @extends ResourceHydratableRequest<\Mollie\Api\Resources\File>
 */
class GetFileRequest extends ResourceHydratableRequest
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::GET;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = File::class;

    public function __construct(
        private string $fileId,
    ) {
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "files/{$this->fileId}";
    }
}
