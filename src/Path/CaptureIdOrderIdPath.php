<?php
declare(strict_types=1);

namespace AplazameSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class CaptureIdOrderIdPath extends UriParams
{
    #[Required]
    public string $captureId;

    #[Required]
    public string $orderId;
}
