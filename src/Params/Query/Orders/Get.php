<?php

declare(strict_types=1);

namespace AplazameSDK\Params\Query\Orders;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    #[\SDKGenerator\Runtime\Wire('confirmed-isnull')]
    public ?\AplazameSDK\Enums\ConfirmedIsnullEnum $confirmedIsnull;
    #[\SDKGenerator\Runtime\Wire('created-gte')]
    public ?string $createdGte;
    #[\SDKGenerator\Runtime\Wire('id-endswith')]
    public ?string $idEndswith;
    #[\SDKGenerator\Runtime\Wire('id-startswith')]
    public ?string $idStartswith;
    public ?int $page;
    #[\SDKGenerator\Runtime\Wire('total_amount-gte')]
    public ?int $total_amountGte;
    #[\SDKGenerator\Runtime\Wire('total_amount-lte')]
    public ?int $total_amountLte;

    public function __construct(\AplazameSDK\Enums\ConfirmedIsnullEnum|null|\SDKGenerator\Runtime\Omitted $confirmedIsnull = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $createdGte = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $idEndswith = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $idStartswith = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $total_amountGte = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $total_amountLte = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($confirmedIsnull !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->confirmedIsnull = $confirmedIsnull;
        }
        if ($createdGte !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdGte = $createdGte;
        }
        if ($idEndswith !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->idEndswith = $idEndswith;
        }
        if ($idStartswith !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->idStartswith = $idStartswith;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($total_amountGte !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->total_amountGte = $total_amountGte;
        }
        if ($total_amountLte !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->total_amountLte = $total_amountLte;
        }
        $this->validateLevel('request');
    }
}
