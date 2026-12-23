<?php
declare(strict_types=1);

namespace AplazameSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OfflineCheckoutRequest extends DTO
{
    public Billing $billing;

    #[Required]
    public Customer $customer;

    public OfflineCheckoutRequestMerchant $merchant;

    #[Required]
    public Order $order;

    public Shipping $shipping;
}
