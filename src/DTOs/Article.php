<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Article extends DTO
{
    public string $description;

    public int $discount;

    public int $discount_rate;

    #[Required]
    public string $id;

    #[Required]
    public string $image_url;

    #[Required]
    public string $name;

    #[Required]
    public int $price;

    #[Required]
    public int $quantity;

    public int $tax_rate;

    #[Required]
    public string $url;
}
