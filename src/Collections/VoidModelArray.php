<?php
declare(strict_types=1);

namespace AplazameSDK\Collections;

use \AplazameSDK\DTOs\VoidModel;
use \TypedArray\TypedCollection;

final class VoidModelArray extends TypedCollection
{
    protected VoidModel $type;
}
