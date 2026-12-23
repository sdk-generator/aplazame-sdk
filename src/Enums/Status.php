<?php
declare(strict_types=1);

namespace AplazameSDK\Enums;

enum Status: string
{
    case Ko = 'ko';
    case Ok = 'ok';
    case Pending = 'pending';
}
