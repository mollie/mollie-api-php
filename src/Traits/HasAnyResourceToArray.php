<?php

declare(strict_types=1);

namespace Mollie\Api\Traits;

/**
 * Keeps toArray() working on resources whose webhook entities used to hydrate
 * to AnyResource before they got a class of their own.
 */
trait HasAnyResourceToArray
{
    /**
     * @var array<string, mixed>
     */
    private array $rawAttributes = [];

    /**
     * @internal
     *
     * @param  array<string, mixed>  $attributes
     */
    public function setRawAttributes(array $attributes): void
    {
        $this->rawAttributes = $attributes;
    }

    /**
     * The attributes this resource was hydrated from, in the shape AnyResource::toArray() returns.
     * Later changes to the resource's properties are not reflected.
     */
    public function toArray(): array
    {
        return $this->rawAttributes;
    }
}
