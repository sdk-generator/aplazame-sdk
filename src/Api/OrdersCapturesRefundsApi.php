<?php
declare(strict_types=1);

namespace AplazameSDK\Api;

use \UnexpectedValueException;
use \AplazameSDK\AplazameSDK;
use \AplazameSDK\DTOs\{Amount, Capture, Error};
use \AplazameSDK\Path\CaptureIdOrderIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class OrdersCapturesRefundsApi extends AplazameSDK
{
    public static function getByOrderIdAndCaptureId(
        CaptureIdOrderIdPath $path,
        ?Connector $connector = null,
    ): Capture {
        /** @var Capture $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/orders/{orderId}/captures/{captureId}/refunds',
            path: $path,
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [200 => Capture::class, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByOrderIdAndCaptureId(
        CaptureIdOrderIdPath $path,
        Amount $body,
        ?Connector $connector = null,
    ): Capture {
        /** @var Capture $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/orders/{orderId}/captures/{captureId}/refunds',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [200 => Capture::class, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
