<?php

declare(strict_types=1);

namespace AplazameSDK\Collections;

/** @extends \TypedArray\TypedArray<\AplazameSDK\DTOs\Refund> */
final class RefundArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \AplazameSDK\DTOs\Refund::class;
}
