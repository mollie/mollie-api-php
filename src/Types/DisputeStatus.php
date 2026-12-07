<?php

namespace Mollie\Api\Types;

/**
 * The status of a dispute.
 */
class DisputeStatus
{
    public const OPEN = 'open';

    public const RESPONSE_REQUIRED = 'response-required';

    public const UNDER_REVIEW = 'under-review';

    public const LOST = 'lost';

    public const WON = 'won';
}
