<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\Enums\CheckoutStatusStatus;
use \SDKRuntime\Models\DTO;

final class CheckoutStatus extends DTO
{
    public Currency $currency;

    public string $id;

    public string $mid;

    public bool $sandbox;

    public CheckoutStatusStatus $status;

    public string $status_reason;

    public int $total_amount;
}
