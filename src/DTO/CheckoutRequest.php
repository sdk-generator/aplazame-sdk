<?php
declare(strict_types=1);

namespace AplazameSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CheckoutRequest extends DTO
{
    public Billing $billing;

    #[Required]
    public Customer $customer;

    #[Required]
    public Merchant $merchant;

    #[Required]
    public Order $order;

    public Product $product;

    #[Required]
    public Shipping $shipping;
}
