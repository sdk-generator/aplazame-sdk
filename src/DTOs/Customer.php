<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\DTOs\Customer\Address;
use \AplazameSDK\Enums\{CustomerGender, CustomerType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Customer extends DTO
{
    public Address $address;

    public string $birthday;

    public string $date_joined;

    #[Required]
    public string $email;

    public string $first_name;

    public CustomerGender $gender;

    public string $id;

    public string $language;

    public string $last_login;

    public string $last_name;

    public string $phone;

    public CustomerType $type;
}
