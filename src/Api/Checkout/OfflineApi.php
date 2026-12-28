<?php
declare(strict_types=1);

namespace AplazameSDK\Api\Checkout;

use \UnexpectedValueException;
use \AplazameSDK\AplazameSDK;
use \AplazameSDK\DTOs\{Checkout, Error, OfflineCheckoutRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class OfflineApi extends AplazameSDK
{
    public static function post(
        OfflineCheckoutRequest $body,
        ?Connector $connector = null,
    ): Checkout {
        /** @var Checkout $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/checkout/offline',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [201 => Checkout::class, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
