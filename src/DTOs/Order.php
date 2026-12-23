<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\Collections\OrderArticles;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Order extends DTO
{
    #[Required]
    public OrderArticles $articles;

    public int $cart_discount;

    public int $cart_discount_rate;

    #[Required]
    public string $currency;

    public int $discount;

    public int $discount_rate;

    #[Required]
    public string $id;

    public OrderOptions $options;

    public int $tax_rate;

    #[Required]
    public int $total_amount;
}
