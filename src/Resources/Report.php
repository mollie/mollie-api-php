<?php

declare(strict_types=1);

namespace Mollie\Api\Resources;

use Mollie\Api\Contracts\Arrayable;
use Mollie\Api\Contracts\RetainsRawAttributes;
use Mollie\Api\Traits\HasAnyResourceToArray;
use Mollie\Api\Types\ReportStatus;

/**
 * A generated report, such as a transaction margin report. In private beta at Mollie; the API may still change.
 *
 * @see https://docs.mollie.com/reference/get-report
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class Report extends BaseResource implements Arrayable, RetainsRawAttributes
{
    use HasAnyResourceToArray;

    public string $id;

    public ?string $reportType = null;

    public ?string $fromDate = null;

    public ?string $untilDate = null;

    public ReportStatus|string $status;

    /**
     * @var \stdClass|null
     */
    public $statusReason;

    public string $createdAt;

    public ?string $completedAt = null;

    public ?string $failedAt = null;

    /**
     * When the download link in `_links.download` expires.
     */
    public ?string $downloadExpiresAt = null;
}
