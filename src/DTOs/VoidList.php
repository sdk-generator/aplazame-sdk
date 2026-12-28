<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\Collections\VoidModelArray;
use \SDKRuntime\Models\DTO;

final class VoidList extends DTO
{
    public int $remaining_amount;

    public VoidModelArray $results;
}
