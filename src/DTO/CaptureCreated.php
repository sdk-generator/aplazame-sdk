<?php
declare(strict_types=1);

namespace AplazameSDK\DTO;

use \AplazameSDK\Collections\CaptureCreatedRefunds;
use \SDKRuntime\Models\DTO;

final class CaptureCreated extends DTO
{
    public int $amount;

    public string $created;

    public string $id;

    public int $refunded_amount;

    public CaptureCreatedRefunds $refunds;

    public int $remaining_amount;

    public int $remaining_capture_amount;
}
