<?php

declare(strict_types=1);

namespace Mollie\Api\Types;

/**
 * The status of a report.
 */
enum ReportStatus: string
{
    case Pending = 'pending';
    case Completed = 'completed';
    case Failed = 'failed';
}
