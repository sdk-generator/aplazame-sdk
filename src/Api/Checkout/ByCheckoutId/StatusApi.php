<?php
declare(strict_types=1);

namespace AplazameSDK\Api\Checkout\ByCheckoutId;

use \UnexpectedValueException;
use \AplazameSDK\AplazameSDK;
use \AplazameSDK\DTOs\{CheckoutStatus, Error};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class StatusApi extends AplazameSDK
{
    public static function getByCheckoutId(
        string $checkoutId,
        ?Connector $connector = null,
    ): CheckoutStatus {
        /** @var CheckoutStatus $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/checkout/{checkoutId}/status',
            path: new UriParams(['checkoutId' => $checkoutId]),
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [200 => CheckoutStatus::class, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
