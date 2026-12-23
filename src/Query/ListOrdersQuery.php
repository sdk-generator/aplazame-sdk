<?php
declare(strict_types=1);

namespace AplazameSDK\Query;

use \AplazameSDK\Enums\Orders\Get\QueryConfirmedIsnull;
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\QueryParams;

final class ListOrdersQuery extends QueryParams
{
    #[Wire('confirmed-isnull')]
    public QueryConfirmedIsnull $confirmedIsnull;

    #[Wire('created-gte')]
    public string $createdGte;

    #[Wire('id-endswith')]
    public string $idEndswith;

    #[Wire('id-startswith')]
    public string $idStartswith;

    public int $page;

    #[Wire('total_amount-gte')]
    public int $total_amountGte;

    #[Wire('total_amount-lte')]
    public int $total_amountLte;
}
