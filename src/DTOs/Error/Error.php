<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs\Error;

use \AplazameSDK\Collections\ErrorErrorFields;
use \SDKRuntime\Models\DTO;

final class Error extends DTO
{
    public ErrorErrorFields $fields;

    public string $message;

    public string $type;
}
