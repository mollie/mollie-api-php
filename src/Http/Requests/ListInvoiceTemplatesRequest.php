<?php

declare(strict_types=1);

namespace Mollie\Api\Http\Requests;

use Mollie\Api\Contracts\IsIteratable;
use Mollie\Api\Resources\InvoiceTemplateCollection;
use Mollie\Api\Traits\IsIteratableRequest;

/**
 * List invoice templates.
 *
 * @see https://docs.mollie.com/reference/list-invoice-templates
 *
 * @extends PaginatedRequest<\Mollie\Api\Resources\InvoiceTemplateCollection>
 */
class ListInvoiceTemplatesRequest extends PaginatedRequest implements IsIteratable
{
    use IsIteratableRequest;

    /**
     * The resource class the request should be casted to.
     */
    protected ?string $hydratableResource = InvoiceTemplateCollection::class;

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
        return 'connect/invoice-templates';
    }
}
