<?php

declare(strict_types=1);

namespace Mollie\Api\Types;

/**
 * The status of an unmatched credit transfer.
 */
enum UnmatchedCreditTransferStatus: string
{
    case Received = 'received';
    case Matched = 'matched';
    case Returned = 'returned';
    case Expired = 'expired';
}
