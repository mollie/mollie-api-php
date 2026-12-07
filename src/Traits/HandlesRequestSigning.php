<?php

declare(strict_types=1);

namespace Mollie\Api\Traits;

use Mollie\Api\Http\Auth\RequestSigner;
use Mollie\Api\Http\PendingRequest;

/**
 * @mixin \Mollie\Api\MollieApiClient
 */
trait HandlesRequestSigning
{
    protected ?RequestSigner $requestSigner = null;

    /**
     * Sign every live-mode request with the X-Client-Signature and X-Client-Signed-At headers.
     *
     * @param  RequestSigner|string  $privateKey  An Ed25519 private key in PEM (PKCS#8) format, or a configured signer.
     */
    public function setRequestSigningKey($privateKey): self
    {
        $this->requestSigner = $privateKey instanceof RequestSigner
            ? $privateKey
            : new RequestSigner($privateKey);

        return $this;
    }

    public function clearRequestSigningKey(): self
    {
        $this->requestSigner = null;

        return $this;
    }

    public function getRequestSigner(): ?RequestSigner
    {
        return $this->requestSigner;
    }

    /**
     * Runs after every request middleware and data transformation, so the
     * signature covers the exact method, path, query and body that are sent.
     */
    protected function signRequest(PendingRequest $pendingRequest): PendingRequest
    {
        if ($this->requestSigner === null || $pendingRequest->getTestmode()) {
            return $pendingRequest;
        }

        foreach ($this->requestSigner->headersFor($pendingRequest->createPsrRequest()) as $name => $value) {
            $pendingRequest->headers()->add($name, $value);
        }

        return $pendingRequest;
    }
}
