<?php
declare(strict_types=1);

namespace AplazameSDK\DTO;

use \AplazameSDK\Collections\ErrorErrorFields;
use \SDKRuntime\Models\DTO;

final class ErrorError extends DTO
{
    public ErrorErrorFields $fields;

    public string $message;

    public string $type;
}
