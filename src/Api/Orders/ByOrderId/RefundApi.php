<?php
declare(strict_types=1);

namespace AplazameSDK\Api\Orders\ByOrderId;

use \UnexpectedValueException;
use \AplazameSDK\AplazameSDK;
use \AplazameSDK\DTOs\{Amount, Error, RemainingAmount};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RefundApi extends AplazameSDK
{
    public static function getByOrderId(
        string $orderId,
        ?Connector $connector = null,
    ): RemainingAmount {
        /** @var RemainingAmount $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/orders/{orderId}/refund',
            path: new UriParams(['orderId' => $orderId]),
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [200 => RemainingAmount::class, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByOrderId(
        string $orderId,
        Amount $body,
        ?Connector $connector = null,
    ): RemainingAmount {
        /** @var RemainingAmount $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/orders/{orderId}/refund',
            path: new UriParams(['orderId' => $orderId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [200 => RemainingAmount::class, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
