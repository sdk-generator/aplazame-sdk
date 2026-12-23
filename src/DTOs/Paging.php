<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Paging extends DTO
{
    public int $count;

    public ?string $next;

    public ?string $previous;
}
