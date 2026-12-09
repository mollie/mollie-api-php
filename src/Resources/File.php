<?php

namespace Mollie\Api\Resources;

use Mollie\Api\Contracts\Arrayable;
use Mollie\Api\Contracts\RetainsRawAttributes;
use Mollie\Api\Traits\HasAnyResourceToArray;
use Mollie\Api\Traits\HasMode;
use Mollie\Api\Types\FileStatus;

/**
 * An uploaded file, such as dispute evidence. In private beta at Mollie; the API may still change.
 *
 * @see https://docs.mollie.com/reference/get-file
 *
 * @property \Mollie\Api\MollieApiClient $connector
 */
class File extends BaseResource implements Arrayable, RetainsRawAttributes
{
    use HasAnyResourceToArray;
    use HasMode;

    /**
     * @var string
     */
    public $id;

    /**
     * 'live' or 'test'.
     *
     * @var string|null
     */
    public $mode;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string|null
     */
    public $expiresAt;

    /**
     * @var string|null
     */
    public $filename;

    /**
     * @var int|null
     */
    public $sizeInBytes;

    /**
     * What the file is for, such as 'dispute-evidence'.
     *
     * @var string|null
     */
    public $purpose;

    /**
     * @var string|null
     */
    public $profileId;

    /**
     * @see FileStatus
     *
     * @var string
     */
    public $status;

    /**
     * @var string|null
     */
    public $statusReason;
}
