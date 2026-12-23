<?php
declare(strict_types=1);

namespace AplazameSDK\DTOs;

use \AplazameSDK\Collections\OrderListResults;
use \SDKRuntime\Models\DTO;

final class OrderList extends DTO
{
    public Cursor $cursor;

    public Paging $paging;

    public OrderListResults $results;
}
