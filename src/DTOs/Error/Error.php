<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs\Error;

use \AplazameSDK\Collections\Error\Error\Fields;
use \SDKRuntime\Models\DTO;

final class Error extends DTO
{
    public Fields $fields;

    public string $message;

    public string $type;
}
