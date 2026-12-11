<?php

declare(strict_types=1);

namespace AplazameSDK\Collections;

/** @extends \TypedArray\TypedArray<\AplazameSDK\DTOs\HistoryItem> */
final class HistoryItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \AplazameSDK\DTOs\HistoryItem::class;
}
