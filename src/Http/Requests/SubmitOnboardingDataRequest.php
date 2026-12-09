<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\HasPayload;
use Mollie\Api\Http\Request;
use Mollie\Api\Traits\HasJsonPayload;
use Mollie\Api\Types\Method;

/**
 * Submit onboarding data for the organization.
 *
 * @see https://docs.mollie.com/reference/submit-onboarding-data
 */
class SubmitOnboardingDataRequest extends Request implements HasPayload
{
    use HasJsonPayload;

    /**
     * Define the HTTP method.
     */
    protected static string $method = Method::POST;

    private ?array $organization;

    private ?array $profile;

    public function __construct(
        ?array $organization = null,
        ?array $profile = null
    ) {
        $this->organization = $organization;
        $this->profile = $profile;
    }

    protected function defaultPayload(): array
    {
        return [
            'organization' => $this->organization,
            'profile' => $this->profile,
        ];
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return 'onboarding/me';
    }
}
