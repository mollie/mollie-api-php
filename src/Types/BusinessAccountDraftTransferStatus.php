<?php

declare(strict_types=1);

namespace Mollie\Api\Types;

/**
 * The status of a business account draft transfer.
 */
enum BusinessAccountDraftTransferStatus: string
{
    case PendingReview = 'pending-review';
    case Approved = 'approved';
    case Declined = 'declined';
}
