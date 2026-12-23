<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\DTOs\OfflineCheckoutRequest\Merchant;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OfflineCheckoutRequest extends DTO
{
    public Billing $billing;

    #[Required]
    public Customer $customer;

    public Merchant $merchant;

    #[Required]
    public Order $order;

    public Shipping $shipping;
}
