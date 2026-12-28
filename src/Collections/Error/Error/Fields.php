<?php
declare(strict_types=1);

namespace AplazameSDK\Collections\Error\Error;

use \AplazameSDK\Collections\Strings;
use \TypedArray\TypedMap;

final class Fields extends TypedMap
{
    protected Strings $type;
}
