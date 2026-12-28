<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Billing extends DTO
{
    public string $address_addition;

    public string $alt_phone;

    #[Required]
    public string $city;

    #[Required]
    public string $country;

    #[Required]
    public string $first_name;

    #[Required]
    public string $last_name;

    public string $phone;

    #[Required]
    public string $postcode;

    #[Required]
    public string $state;

    #[Required]
    public string $street;
}
