<?php

declare(strict_types=1);

namespace AplazameSDK\PathParams\Orders\ByOrderId\Captures\ByCaptureId;

final class Refunds extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'captureId',
        'orderId',
    ];

    public string $captureId;
    public string $orderId;

    public function __construct(string $captureId, string $orderId)
    {
        $this->captureId = $captureId;
        $this->orderId = $orderId;
        $this->validateLevel('request');
    }
}
