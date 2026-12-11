<?php

declare(strict_types=1);

namespace AplazameSDK\Collections;

/** @extends \TypedArray\TypedArray<\AplazameSDK\DTOs\VoidDTO> */
final class VoidArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \AplazameSDK\DTOs\VoidDTO::class;
}
