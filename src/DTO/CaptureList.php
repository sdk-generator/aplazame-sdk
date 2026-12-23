<?php
declare(strict_types=1);

namespace AplazameSDK\DTO;

use \AplazameSDK\Collections\CaptureListResults;
use \SDKRuntime\Models\DTO;

final class CaptureList extends DTO
{
    public int $remaining_capture_amount;

    public CaptureListResults $results;
}
