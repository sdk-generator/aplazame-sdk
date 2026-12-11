<?php

declare(strict_types=1);

namespace AplazameSDK\Collections;

/** @extends \TypedArray\TypedArray<\AplazameSDK\DTOs\Campaign> */
final class CampaignArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \AplazameSDK\DTOs\Campaign::class;
}
