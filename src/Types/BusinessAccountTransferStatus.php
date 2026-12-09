<?php

declare(strict_types=1);

namespace Mollie\Api\Types;

/**
 * The status of a business account transfer.
 */
enum BusinessAccountTransferStatus: string
{
    case Requested = 'requested';
    case Initiated = 'initiated';
    case PendingReview = 'pending-review';
    case Processed = 'processed';
    case Failed = 'failed';
    case Blocked = 'blocked';
    case Returned = 'returned';
}
