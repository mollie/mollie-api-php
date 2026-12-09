<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\IsIteratable;
use Mollie\Api\Resources\FileCollection;
use Mollie\Api\Traits\IsIteratableRequest;

/**
 * List uploaded files.
 *
 * @see https://docs.mollie.com/reference/list-files
 *
 * @extends PaginatedRequest<\Mollie\Api\Resources\FileCollection>
 */
class ListFilesRequest extends PaginatedRequest implements IsIteratable
{
    use IsIteratableRequest;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = FileCollection::class;

    public function __construct(
        ?string $from = null,
        ?int $limit = null,
        private ?string $purpose = null,
    ) {
        parent::__construct($from, $limit);
    }

    protected function defaultQuery(): array
    {
        return array_merge(parent::defaultQuery(), [
            'purpose' => $this->purpose,
        ]);
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return 'files';
    }
}
