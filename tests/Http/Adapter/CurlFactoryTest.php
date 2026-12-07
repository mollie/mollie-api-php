<?php

namespace Tests\Http\Adapter;

use Mollie\Api\Fake\MockMollieClient;
use Mollie\Api\Http\Adapter\CurlFactory;
use Mollie\Api\Http\PendingRequest;
use Mollie\Api\Http\Requests\DynamicGetRequest;
use PHPUnit\Framework\TestCase;

class CurlFactoryTest extends TestCase
{
    /** @test */
    public function keeps_a_supplied_content_type(): void
    {
        $request = $this->sentRequest(['content-type' => 'multipart/form-data; boundary=abc', 'Accept' => 'application/json']);

        $this->assertStringContainsString("\r\ncontent-type: multipart/form-data; boundary=abc\r\n", $request);
        $this->assertSame(1, substr_count(strtolower($request), "\r\ncontent-type:"));
    }

    /** @test */
    public function defaults_the_content_type_to_json(): void
    {
        $request = $this->sentRequest(['Accept' => 'application/json']);

        $this->assertStringContainsString("\r\nContent-Type: application/json\r\n", $request);
    }

    /**
     * Send the request the factory configures to a local socket and return the raw bytes it wrote.
     */
    private function sentRequest(array $headers): string
    {
        $server = stream_socket_server('tcp://127.0.0.1:0', $errno, $error);
        $this->assertNotFalse($server, $error);
        $address = stream_socket_get_name($server, false);

        $handle = CurlFactory::new("http://{$address}/v2/files", new PendingRequest(new MockMollieClient, new DynamicGetRequest('/v2/files')))
            ->withHeaders($headers)
            ->withMethod('POST', 'body')
            ->create();
        curl_setopt($handle, CURLOPT_TIMEOUT_MS, 300);

        // Nothing answers, so curl times out after writing the request into the socket buffer.
        curl_exec($handle);

        $connection = stream_socket_accept($server, 1);
        $this->assertNotFalse($connection);
        $request = (string) fread($connection, 8192);
        fclose($connection);
        fclose($server);

        return $request;
    }
}
