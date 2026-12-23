<?php
declare(strict_types=1);

namespace AplazameSDK\Collections;

use \AplazameSDK\DTO\HistoryItem;
use \TypedArray\TypedCollection;

final class SendOrderHistoryBody extends TypedCollection
{
    protected HistoryItem $type;
}
