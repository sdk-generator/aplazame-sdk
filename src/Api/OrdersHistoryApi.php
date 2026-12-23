<?php
declare(strict_types=1);

namespace AplazameSDK\Api;

use \AplazameSDK\AplazameSDK;
use \AplazameSDK\Collections\SendOrderHistoryBody;
use \AplazameSDK\DTOs\Error;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class OrdersHistoryApi extends AplazameSDK
{
    public static function postByOrderId(
        string $orderId,
        SendOrderHistoryBody $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/orders/{orderId}/history',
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
