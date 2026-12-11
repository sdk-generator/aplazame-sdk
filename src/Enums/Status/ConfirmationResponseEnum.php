<?php

declare(strict_types=1);

namespace AplazameSDK\Enums\Status;

/**
 * Used by:
 * - ConfirmationResponse.Status
 */
enum ConfirmationResponseEnum: string
{
    case Ko = 'ko';
    case Ok = 'ok';
}
