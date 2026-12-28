<?php
declare(strict_types=1);

namespace AplazameSDK\Collections;

use \AplazameSDK\DTOs\Campaign;
use \TypedArray\TypedCollection;

final class CampaignArray extends TypedCollection
{
    protected Campaign $type;
}
