<?php
declare(strict_types=1);

namespace AplazameSDK\Collections;

use \AplazameSDK\DTO\Campaign;
use \TypedArray\TypedCollection;

final class CampaignListResults extends TypedCollection
{
    protected Campaign $type;
}
