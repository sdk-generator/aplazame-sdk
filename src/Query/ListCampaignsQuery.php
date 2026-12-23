<?php
declare(strict_types=1);

namespace AplazameSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ListCampaignsQuery extends QueryParams
{
    public int $page;
}
