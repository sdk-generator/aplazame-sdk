<?php
declare(strict_types=1);

namespace AplazameSDK\Path\Orders\ByOrderId\Captures\ByCaptureId;

use \SDKRuntime\Request\UriParams;

final class Refunds extends UriParams
{
    public string $captureId;

    public string $orderId;
}
