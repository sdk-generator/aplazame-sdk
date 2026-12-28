<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\Enums\ShippingMethod;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Shipping extends DTO
{
    public string $address_addition;

    public string $alt_phone;

    #[Required]
    public string $city;

    #[Required]
    public string $country;

    public int $discount;

    public int $discount_rate;

    #[Required]
    public string $first_name;

    #[Required]
    public string $last_name;

    public ShippingMethod $method;

    #[Required]
    public string $name;

    public string $phone;

    #[Required]
    public string $postcode;

    #[Required]
    public int $price;

    #[Required]
    public string $state;

    #[Required]
    public string $street;

    public int $tax_rate;
}
