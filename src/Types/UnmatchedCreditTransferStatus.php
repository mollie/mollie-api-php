<?php

namespace Mollie\Api\Types;

/**
 * The status of an unmatched credit transfer.
 */
class UnmatchedCreditTransferStatus
{
    public const RECEIVED = 'received';

    public const MATCHED = 'matched';

    public const RETURNED = 'returned';

    public const EXPIRED = 'expired';
}
