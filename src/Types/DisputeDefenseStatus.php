<?php

namespace Mollie\Api\Types;

/**
 * The status of a dispute defense.
 */
class DisputeDefenseStatus
{
    public const PENDING = 'pending';

    public const SUBMITTED = 'submitted';

    public const COMPLETED = 'completed';
}
