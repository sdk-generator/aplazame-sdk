<?php
declare(strict_types=1);

namespace AplazameSDK\Api;

use \UnexpectedValueException;
use \AplazameSDK\AplazameSDK;
use \AplazameSDK\DTOs\{Checkout, CheckoutRequest, Error};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CheckoutApi extends AplazameSDK
{
    public static function post(
        CheckoutRequest $body,
        ?Connector $connector = null,
    ): Checkout {
        /** @var Checkout $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/checkout',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [200 => Checkout::class, 201 => Checkout::class, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
