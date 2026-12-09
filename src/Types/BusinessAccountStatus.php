<?php

declare(strict_types=1);

namespace Mollie\Api\Types;

/**
 * The status of a business account.
 */
enum BusinessAccountStatus: string
{
    case Active = 'active';
    case Blocked = 'blocked';
    case Closed = 'closed';
}
