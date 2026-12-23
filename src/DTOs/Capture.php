<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\Collections\CaptureRefunds;
use \SDKRuntime\Models\DTO;

final class Capture extends DTO
{
    public int $amount;

    public string $created;

    public string $id;

    public int $refunded_amount;

    public CaptureRefunds $refunds;

    public int $remaining_amount;
}
