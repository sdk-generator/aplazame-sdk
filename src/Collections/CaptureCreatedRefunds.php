<?php
declare(strict_types=1);

namespace AplazameSDK\Collections;

use \AplazameSDK\DTO\Refund;
use \TypedArray\TypedCollection;

final class CaptureCreatedRefunds extends TypedCollection
{
    protected Refund $type;
}
