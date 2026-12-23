<?php
declare(strict_types=1);

namespace AplazameSDK\Collections;

use \AplazameSDK\DTOs\Refund;
use \TypedArray\TypedCollection;

final class CaptureRefunds extends TypedCollection
{
    protected Refund $type;
}
