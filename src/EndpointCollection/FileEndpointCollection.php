<?php

declare(strict_types=1);

namespace Mollie\Api\EndpointCollection;

use Mollie\Api\Exceptions\RequestException;
use Mollie\Api\Factories\ListFilesRequestFactory;
use Mollie\Api\Http\Data\FileUpload;
use Mollie\Api\Http\Requests\GetFileRequest;
use Mollie\Api\Http\Requests\UploadFileRequest;
use Mollie\Api\Resources\File;
use Mollie\Api\Resources\FileCollection;
use Mollie\Api\Resources\LazyCollection;

class FileEndpointCollection extends EndpointCollection
{
    /**
     * Upload a file, such as dispute evidence.
     *
     * @param  FileUpload|string  $file  The file, or the path of a file to upload.
     *
     * @throws RequestException
     */
    public function upload($file, string $purpose = 'dispute-evidence', ?string $profileId = null): File
    {
        $file = $file instanceof FileUpload ? $file : FileUpload::fromPath($file);

        /** @var File */
        return $this->send(new UploadFileRequest($file, $purpose, $profileId));
    }

    /**
     * Retrieve an uploaded file.
     *
     * @throws RequestException
     */
    public function get(string $fileId): File
    {
        /** @var File */
        return $this->send(new GetFileRequest($fileId));
    }

    /**
     * Retrieve a page of uploaded files.
     *
     * @throws RequestException
     */
    public function page(?string $from = null, ?int $limit = null, array $filters = []): FileCollection
    {
        $request = ListFilesRequestFactory::new()
            ->withQuery([
                'from' => $from,
                'limit' => $limit,
                'filters' => $filters,
            ])
            ->create();

        /** @var FileCollection */
        return $this->send($request);
    }

    /**
     * Iterate over all uploaded files.
     *
     * @param  bool  $iterateBackwards  Set to true for reverse order iteration (default is false).
     */
    public function iterator(?string $from = null, ?int $limit = null, array $filters = [], bool $iterateBackwards = false): LazyCollection
    {
        $request = ListFilesRequestFactory::new()
            ->withQuery([
                'from' => $from,
                'limit' => $limit,
                'filters' => $filters,
            ])
            ->create();

        return $this->send(
            $request
                ->useIterator()
                ->setIterationDirection($iterateBackwards)
        );
    }
}
