<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Resources\File;
use Mollie\Api\Types\Method;

/**
 * Retrieve an uploaded file.
 *
 * @see https://docs.mollie.com/reference/get-file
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
    protected $hydratableResource = File::class;

    private string $fileId;

    public function __construct(
        string $fileId
    ) {
        $this->fileId = $fileId;
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return "files/{$this->fileId}";
    }
}
