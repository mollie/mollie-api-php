<?php

declare(strict_types=1);

namespace Mollie\Api\Types;

/**
 * The status of a dispute.
 */
enum DisputeStatus: string
{
    case Open = 'open';
    case ResponseRequired = 'response-required';
    case UnderReview = 'under-review';
    case Lost = 'lost';
    case Won = 'won';
}
