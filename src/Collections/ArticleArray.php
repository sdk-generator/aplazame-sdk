<?php

declare(strict_types=1);

namespace AplazameSDK\Collections;

/** @extends \TypedArray\TypedArray<\AplazameSDK\DTOs\Article> */
final class ArticleArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \AplazameSDK\DTOs\Article::class;
}
