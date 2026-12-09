<?php

declare(strict_types=1);

namespace Mollie\Api\Contracts;

/**
 * Marks a resource that keeps the attributes it was hydrated from, so it can
 * still return them from toArray() the way AnyResource does.
 *
 * @deprecated Removed in the next major, together with toArray() on the resources that implement it.
 *
 * @internal
 */
interface RetainsRawAttributes
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function setRawAttributes(array $attributes): void;
}
