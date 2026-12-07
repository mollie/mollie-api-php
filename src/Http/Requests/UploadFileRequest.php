<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Http\Data\FileUpload;
use Mollie\Api\Repositories\MultipartPayloadRepository;
use Mollie\Api\Resources\File;
use Mollie\Api\Types\Method;

/**
 * Upload a file, such as dispute evidence, as multipart/form-data.
 *
 * @see https://docs.mollie.com/reference/upload-file
 */
class UploadFileRequest extends ResourceHydratableRequest implements HasPayload
{
    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::POST;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = File::class;

    private ?MultipartPayloadRepository $body = null;

    private FileUpload $file;

    private string $purpose;

    private ?string $profileId;

    public function __construct(FileUpload $file, string $purpose = 'dispute-evidence', ?string $profileId = null)
    {
        $this->file = $file;
        $this->purpose = $purpose;
        $this->profileId = $profileId;
    }

    public function payload(): MultipartPayloadRepository
    {
        return $this->body ??= new MultipartPayloadRepository([
            'file' => $this->file,
            'purpose' => $this->purpose,
            'profileId' => $this->profileId,
        ]);
    }

    protected function defaultHeaders(): array
    {
        return [
            'Content-Type' => $this->payload()->contentType(),
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return 'files';
    }
}
