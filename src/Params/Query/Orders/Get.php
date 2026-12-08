<?php

declare(strict_types=1);

namespace AplazameSDK\Params\Query\Orders;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'confirmed-isnull' => 'confirmedIsnull',
            'created-gte' => 'createdGte',
            'id-endswith' => 'idEndswith',
            'id-startswith' => 'idStartswith',
            'page' => 'page',
            'total_amount-gte' => 'total_amountGte',
            'total_amount-lte' => 'total_amountLte',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'confirmed-isnull' => 'confirmedIsnull',
        'created-gte' => 'createdGte',
        'id-endswith' => 'idEndswith',
        'id-startswith' => 'idStartswith',
        'total_amount-gte' => 'total_amountGte',
        'total_amount-lte' => 'total_amountLte',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'confirmedIsnull' => 'confirmed-isnull',
        'createdGte' => 'created-gte',
        'idEndswith' => 'id-endswith',
        'idStartswith' => 'id-startswith',
        'total_amountGte' => 'total_amount-gte',
        'total_amountLte' => 'total_amount-lte',
    ];

    public ?\AplazameSDK\Enums\Orders\Get\Query\ConfirmedIsnullEnum $confirmedIsnull;
    public ?string $createdGte;
    public ?string $idEndswith;
    public ?string $idStartswith;
    public ?int $page;
    public ?int $total_amountGte;
    public ?int $total_amountLte;

    public function __construct(\AplazameSDK\Enums\Orders\Get\Query\ConfirmedIsnullEnum|null|\SDKGenerator\Runtime\Omitted $confirmedIsnull = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $createdGte = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $idEndswith = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $idStartswith = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $total_amountGte = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $total_amountLte = \SDKGenerator\Runtime\Omitted::Value)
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
