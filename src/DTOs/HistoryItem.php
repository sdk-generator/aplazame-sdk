<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\Enums\Status3;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class HistoryItem extends DTO
{
    #[Required]
    public int $amount;

    public Billing $billing;

    #[Required]
    public string $currency;

    public ?int $due;

    #[Required]
    public string $id;

    #[Required]
    public string $order_date;

    public Shipping $shipping;

    #[Required]
    public Status3 $status;

    #[Required]
    public string $type;
}
