<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Cursor extends DTO
{
    public int $after;

    public int $before;
}
