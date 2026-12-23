<?php
declare(strict_types=1);

namespace AplazameSDK\DTO;

use \AplazameSDK\Collections\Integers;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CampaignInput extends DTO
{
    public string $end_date;

    #[Required]
    public int $interest;

    public int $max_order_amount;

    public int $min_order_amount;

    #[Required]
    public string $name;

    public Integers $num_instalments;

    public bool $partial;

    #[Required]
    public string $start_date;
}
