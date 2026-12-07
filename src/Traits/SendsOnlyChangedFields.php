<?php

declare(strict_types=1);

namespace Mollie\Api\Traits;

use Mollie\Api\Contracts\ResourceOrigin;

/**
 * Lets a resource's update() send only the fields that changed since the
 * resource was hydrated, instead of resending values the API may no longer
 * accept. A resource built by hand was never hydrated, so update() sends
 * every field.
 */
trait SendsOnlyChangedFields
{
    /**
     * JSON-encoded updatable fields as hydrated, or null when not hydrated.
     * JSON copies keep in-place edits of nested objects, such as metadata,
     * from changing the recorded values.
     *
     * @var array<string, string|false>|null
     */
    private ?array $hydratedUpdatableFields = null;

    /**
     * The fields update() may send, keyed by their name in the request payload.
     */
    abstract protected function updatableFields(): array;

    /**
     * The hydrator sets the origin right after filling the properties.
     *
     * @return $this
     */
    public function setOrigin(?ResourceOrigin $origin)
    {
        $this->hydratedUpdatableFields = array_map('json_encode', $this->updatableFields());

        return parent::setOrigin($origin);
    }

    protected function changedUpdatableFields(): array
    {
        $fields = $this->updatableFields();

        if ($this->hydratedUpdatableFields === null) {
            return $fields;
        }

        return array_filter(
            $fields,
            fn ($value, $key) => json_encode($value) !== ($this->hydratedUpdatableFields[$key] ?? null),
            ARRAY_FILTER_USE_BOTH
        );
    }
}
