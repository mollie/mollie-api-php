<?php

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

    /**
     * @var string
     */
    public $id;

    /**
     * @var string|null
     */
    public $reportType;

    /**
     * @var string|null
     */
    public $fromDate;

    /**
     * @var string|null
     */
    public $untilDate;

    /**
     * @see ReportStatus
     *
     * @var string
     */
    public $status;

    /**
     * @var \stdClass|null
     */
    public $statusReason;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string|null
     */
    public $completedAt;

    /**
     * @var string|null
     */
    public $failedAt;

    /**
     * When the download link in `_links.download` expires.
     *
     * @var string|null
     */
    public $downloadExpiresAt;
}
