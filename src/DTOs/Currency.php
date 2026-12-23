<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Currency extends DTO
{
    public string $code;

    public string $name;

    public string $numeric;

    public string $symbol;
}
