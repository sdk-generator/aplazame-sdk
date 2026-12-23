<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\DTOs\Error\Error as Error2;
use \SDKRuntime\Models\DTO;

final class Error extends DTO
{
    public Error2 $error;
}
