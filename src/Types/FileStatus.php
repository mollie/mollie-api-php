<?php

namespace Mollie\Api\Types;

/**
 * The processing status of an uploaded file.
 */
class FileStatus
{
    public const PENDING = 'pending';

    public const ACCEPTED = 'accepted';

    public const REJECTED = 'rejected';

    public const FAILED = 'failed';
}
