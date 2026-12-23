<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\Collections\Integers;
use \SDKRuntime\Models\DTO;

final class Campaign extends DTO
{
    public string $created;

    public string $end_date;

    public string $id;

    public int $interest;

    public string $name;

    public Integers $num_instalments;

    public bool $partial;

    public string $start_date;
}
