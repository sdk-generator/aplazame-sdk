<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \AplazameSDK\Api\OrdersApi;
use \SDKClient\Authentication\{Bearer, Security};
use \SDKRuntime\Connector;

$key = getenv('APLAZAME_PRIVATE_KEY') ?: throw new RuntimeException('Set APLAZAME_PRIVATE_KEY.');
$connector = new Connector(
    OrdersApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security(['privateKey' => new Bearer($key)]),
);

$orders = OrdersApi::get(connector: $connector);
echo count($orders->results), " orders on this page\n";
