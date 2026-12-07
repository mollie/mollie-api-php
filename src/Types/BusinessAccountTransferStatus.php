<?php

namespace Mollie\Api\Types;

/**
 * The status of a business account transfer.
 */
class BusinessAccountTransferStatus
{
    public const REQUESTED = 'requested';

    public const INITIATED = 'initiated';

    public const PENDING_REVIEW = 'pending-review';

    public const PROCESSED = 'processed';

    public const FAILED = 'failed';

    public const BLOCKED = 'blocked';

    public const RETURNED = 'returned';
}
