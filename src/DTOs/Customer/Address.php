<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs\Customer;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Address extends DTO
{
    public string $address_addition;

    public string $alt_phone;

    #[Required]
    public string $city;

    #[Required]
    public string $country;

    public string $phone;

    #[Required]
    public string $postcode;

    #[Required]
    public string $state;

    #[Required]
    public string $street;
}
