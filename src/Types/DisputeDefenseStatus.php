<?php

declare(strict_types=1);

namespace Mollie\Api\Types;

/**
 * The status of a dispute defense.
 */
enum DisputeDefenseStatus: string
{
    case Pending = 'pending';
    case Submitted = 'submitted';
    case Completed = 'completed';
}
