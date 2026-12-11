<?php

declare(strict_types=1);

namespace AplazameSDK\DTOs;

final class Product extends \SDKGenerator\Runtime\DTO
{
    public \AplazameSDK\Enums\Type\ProductEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \AplazameSDK\Enums\Type\ProductEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
