<?php

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\IsIteratable;
use Mollie\Api\Resources\FileCollection;
use Mollie\Api\Traits\IsIteratableRequest;

/**
 * List uploaded files.
 *
 * @see https://docs.mollie.com/reference/list-files
 */
class ListFilesRequest extends PaginatedRequest implements IsIteratable
{
    use IsIteratableRequest;

    /**
     * The resource class the request should be casted to.
     */
    protected $hydratableResource = FileCollection::class;

    private ?string $purpose;

    public function __construct(
        ?string $from = null,
        ?int $limit = null,
        ?string $purpose = null
    ) {
        $this->purpose = $purpose;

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
