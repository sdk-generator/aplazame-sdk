<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\Collections\CampaignListResults;
use \SDKRuntime\Models\DTO;

final class CampaignList extends DTO
{
    public Cursor $cursor;

    public Paging $paging;

    public CampaignListResults $results;
}
