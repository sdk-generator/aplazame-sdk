<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\Collections\OrderList\Results;
use \SDKRuntime\Models\DTO;

final class OrderList extends DTO
{
    public Cursor $cursor;

    public Paging $paging;

    public Results $results;
}
