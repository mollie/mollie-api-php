<?php

declare(strict_types=1);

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

    public string $id;

    /**
     * 'live' or 'test'.
     */
    public ?string $mode = null;

    public string $createdAt;

    public ?string $expiresAt = null;

    public ?string $filename = null;

    public ?int $sizeInBytes = null;

    /**
     * What the file is for, such as 'dispute-evidence'.
     */
    public ?string $purpose = null;

    public ?string $profileId = null;

    public FileStatus|string $status;

    public ?string $statusReason = null;
}
