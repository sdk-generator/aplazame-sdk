<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class VoidModel extends DTO
{
    public int $amount;

    public string $created;

    public string $id;
}
