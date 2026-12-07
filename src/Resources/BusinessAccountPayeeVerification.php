<?php

namespace Mollie\Api\Resources;

use Mollie\Api\Traits\HasMode;

/**
 * The outcome of checking a creditor IBAN against the account holder name (Verification of Payee).
 *
 * @see https://docs.mollie.com/reference/verify-payee
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class BusinessAccountPayeeVerification extends BaseResource
{
    use HasMode;

    /**
     * @var \stdClass|null
     */
    public $creditorBankAccount;

    /**
     * 'live' or 'test'.
     *
     * @var string|null
     */
    public $mode;

    /**
     * The outcome: 'match', 'close-match', 'no-match' or 'not-available'.
     *
     * @var \stdClass|null
     */
    public $verificationResult;

    /**
     * @var string|null
     */
    public $createdAt;
}
