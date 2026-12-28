<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Refund extends DTO
{
    public string $accrual_date;

    public int $amount;

    public bool $completed;

    public bool $completed_but_defaults;

    public string $created;

    public int $credit_to_customer;

    public string $id;

    public int $pending_amount;
}
