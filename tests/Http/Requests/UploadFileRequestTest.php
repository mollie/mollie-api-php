<?php

namespace Tests\Http\Requests;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Fake\MockResponse;
use Mollie\Api\Http\Data\FileUpload;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\UploadFileRequest;
use Mollie\Api\Resources\File;
use PHPUnit\Framework\TestCase;

class UploadFileRequestTest extends TestCase
{
    /** @test */
    public function it_uploads_the_file_as_multipart_form_data(): void
    {
        $client = new MockMollieClient([
            UploadFileRequest::class => MockResponse::created('file'),
        ]);

        $request = new UploadFileRequest(new FileUpload("%PDF-1.4\nbinary", 'receipt.pdf', 'application/pdf'), 'dispute-evidence', 'pfl_1');
        $boundary = $request->payload()->boundary();

        $file = $client->send($request);

        $this->assertInstanceOf(File::class, $file);

        $client->assertSent(function (PendingRequest $pendingRequest) use ($boundary) {
            $psr = $pendingRequest->createPsrRequest();

            $this->assertSame('POST', $psr->getMethod());
            $this->assertSame('/v2/files', $psr->getUri()->getPath());
            $this->assertSame('multipart/form-data; boundary='.$boundary, $psr->getHeaderLine('Content-Type'));
            $this->assertSame(
                "--{$boundary}\r\n"
                ."Content-Disposition: form-data; name=\"file\"; filename=\"receipt.pdf\"\r\n"
                ."Content-Type: application/pdf\r\n\r\n"
                ."%PDF-1.4\nbinary\r\n"
                ."--{$boundary}\r\n"
                ."Content-Disposition: form-data; name=\"purpose\"\r\n\r\n"
                ."dispute-evidence\r\n"
                ."--{$boundary}\r\n"
                ."Content-Disposition: form-data; name=\"profileId\"\r\n\r\n"
                ."pfl_1\r\n"
                ."--{$boundary}--\r\n",
                (string) $psr->getBody()
            );

            return true;
        });
    }

    /** @test */
    public function the_endpoint_collection_reads_a_file_from_disk(): void
    {
        $client = new MockMollieClient([
            UploadFileRequest::class => MockResponse::created('file'),
        ]);
        $path = tempnam(sys_get_temp_dir(), 'evidence');
        file_put_contents($path, 'evidence-bytes');

        try {
            $client->files->upload($path);
        } finally {
            unlink($path);
        }

        $client->assertSent(function (PendingRequest $pendingRequest) use ($path) {
            $body = (string) $pendingRequest->createPsrRequest()->getBody();

            return strpos($body, 'filename="'.basename($path).'"') !== false
                && strpos($body, "evidence-bytes\r\n") !== false
                && strpos($body, 'name="profileId"') === false;
        });
    }
}
