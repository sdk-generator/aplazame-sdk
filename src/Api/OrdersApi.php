<?php
declare(strict_types=1);

namespace AplazameSDK\Api;

use \UnexpectedValueException;
use \AplazameSDK\AplazameSDK;
use \AplazameSDK\Collections\ValueMap;
use \AplazameSDK\DTOs\{Error, OrderEdit, OrderList, OrderPatch};
use \AplazameSDK\Query\ListOrdersQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class OrdersApi extends AplazameSDK
{
    public static function get(
        ?ListOrdersQuery $query = null,
        ?Connector $connector = null,
    ): OrderList {
        /** @var OrderList $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/orders',
            query: $query,
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [200 => OrderList::class, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByOrderId(
        string $orderId,
        ?Connector $connector = null,
    ): ValueMap {
        /** @var ValueMap $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/orders/{orderId}',
            path: new UriParams(['orderId' => $orderId]),
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [200 => ValueMap::class, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByOrderId(
        string $orderId,
        OrderPatch $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PATCH,
            uri: '/orders/{orderId}',
            path: new UriParams(['orderId' => $orderId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [204 => null, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    public static function putByOrderId(
        string $orderId,
        OrderEdit $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PUT,
            uri: '/orders/{orderId}',
            path: new UriParams(['orderId' => $orderId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [204 => null, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        );
    }
}
