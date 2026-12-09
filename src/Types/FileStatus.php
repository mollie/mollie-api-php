<?php

declare(strict_types=1);

namespace Mollie\Api\Types;

/**
 * The processing status of an uploaded file.
 */
enum FileStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Failed = 'failed';
}
