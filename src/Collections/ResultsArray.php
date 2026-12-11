<?php

declare(strict_types=1);

namespace AplazameSDK\Collections;

/** @extends \TypedArray\TypedArray<\stdClass> */
final class ResultsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \stdClass::class;
}
