<?php
declare(strict_types=1);

namespace AplazameSDK\Collections;

use \AplazameSDK\DTOs\Capture;
use \TypedArray\TypedCollection;

final class CaptureListResults extends TypedCollection
{
    protected Capture $type;
}
