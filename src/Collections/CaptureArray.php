<?php

declare(strict_types=1);

namespace AplazameSDK\Collections;

/** @extends \TypedArray\TypedArray<\AplazameSDK\DTOs\Capture> */
final class CaptureArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \AplazameSDK\DTOs\Capture::class;
}
