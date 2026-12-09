<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\IsIteratable;
use Mollie\Api\Resources\TaxSchemeCollection;
use Mollie\Api\Traits\IsIteratableRequest;

/**
 * List tax schemes.
 *
 * @see https://docs.mollie.com/reference/list-tax-schemes
 *
 * @extends PaginatedRequest<\Mollie\Api\Resources\TaxSchemeCollection>
 */
class ListTaxSchemesRequest extends PaginatedRequest implements IsIteratable
{
    use IsIteratableRequest;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = TaxSchemeCollection::class;

    public function __construct(
        ?string $from = null,
        ?int $limit = null,
    ) {
        parent::__construct($from, $limit);
    }

    /**
     * The resource path.
     */
    public function resolveResourcePath(): string
    {
        return 'connect/tax-schemes';
    }
}
