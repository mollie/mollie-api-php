<?php

declare(strict_types=1);

namespace Mollie\Api\Repositories;

use Mollie\Api\Contracts\PayloadRepository;
use Mollie\Api\Http\Data\FileUpload;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;

/**
 * Encodes its fields as a multipart/form-data body (RFC 7578). Values that are
 * a {@see FileUpload} become file parts; everything else becomes a text field.
 */
class MultipartPayloadRepository extends ArrayStore implements PayloadRepository
{
    private string $boundary;

    public function __construct(array $data = [], ?string $boundary = null)
    {
        parent::__construct($data);

        $this->boundary = $boundary ?? 'mollie-'.bin2hex(random_bytes(16));
    }

    public function boundary(): string
    {
        return $this->boundary;
    }

    public function contentType(): string
    {
        return 'multipart/form-data; boundary='.$this->boundary;
    }

    public function __toString(): string
    {
        $body = '';

        foreach ($this->store as $name => $value) {
            if ($value === null) {
                continue;
            }

            $body .= "--{$this->boundary}\r\n";

            if ($value instanceof FileUpload) {
                $filename = addcslashes($value->filename, "\"\\\r\n");
                $body .= "Content-Disposition: form-data; name=\"{$name}\"; filename=\"{$filename}\"\r\n";
                $body .= "Content-Type: {$value->contentType}\r\n\r\n";
                $body .= $value->contents."\r\n";

                continue;
            }

            $body .= "Content-Disposition: form-data; name=\"{$name}\"\r\n\r\n";
            $body .= (is_bool($value) ? ($value ? 'true' : 'false') : (string) $value)."\r\n";
        }

        return $body."--{$this->boundary}--\r\n";
    }

    public function toStream(StreamFactoryInterface $streamFactory): StreamInterface
    {
        return $streamFactory->createStream((string) $this);
    }
}
