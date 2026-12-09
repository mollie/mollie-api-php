<?php

declare(strict_types=1);

namespace Mollie\Api\Contracts;

/**
 * Requests whose payload sends top-level null values instead of dropping
 * them, so a PATCH can clear a field. Such requests only put the keys the
 * caller passed in their payload.
 */
interface PreservesNullPayloadValues extends HasPayload
{
    //
}
