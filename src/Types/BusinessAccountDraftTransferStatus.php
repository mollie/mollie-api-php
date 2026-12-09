<?php

namespace Mollie\Api\Types;

/**
 * The status of a business account draft transfer.
 */
class BusinessAccountDraftTransferStatus
{
    public const PENDING_REVIEW = 'pending-review';

    public const APPROVED = 'approved';

    public const DECLINED = 'declined';
}
