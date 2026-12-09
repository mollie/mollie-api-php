<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Data;

use Mollie\Api\Exceptions\LogicException;

/**
 * A file to send in a multipart/form-data request, such as dispute evidence.
 */
class FileUpload
{
    public function __construct(
        public string $contents,
        public string $filename,
        public string $contentType = 'application/octet-stream',
    ) {
    }

    public static function fromPath(string $path, ?string $filename = null, ?string $contentType = null): self
    {
        $contents = @file_get_contents($path);

        if ($contents === false) {
            throw new LogicException("Unable to read the file at {$path}.");
        }

        $detected = function_exists('mime_content_type') ? @mime_content_type($path) : false;

        return new self(
            $contents,
            $filename ?? basename($path),
            $contentType ?? ($detected ?: 'application/octet-stream')
        );
    }
}
