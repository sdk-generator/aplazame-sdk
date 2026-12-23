<?php
declare(strict_types=1);

namespace AplazameSDK\Collections;

use \AplazameSDK\DTOs\Article;
use \TypedArray\TypedCollection;

final class OrderArticles extends TypedCollection
{
    protected Article $type;
}
