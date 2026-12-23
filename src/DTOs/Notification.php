<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\Enums\NotificationStatus;
use \SDKRuntime\Models\DTO;

final class Notification extends DTO
{
    public ?string $cancelled;

    public ?string $confirmed;

    public string $created;

    public Currency $currency;

    public int $discount;

    public int $discount_rate;

    public ?string $expired;

    public ?string $expires_at;

    public string $id;

    public string $mid;

    public bool $rejected;

    public bool $sandbox;

    public NotificationStatus $status;

    public string $status_reason;

    public int $tax_rate;

    public int $total_amount;

    public ?string $verified;
}
