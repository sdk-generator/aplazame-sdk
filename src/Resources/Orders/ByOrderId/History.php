<?php

declare(strict_types=1);

namespace AplazameSDK\Resources\Orders\ByOrderId;

final class History extends \AplazameSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/orders/{orderId}/history',
        'security' => [
            [
                'privateKey' => [],
            ],
        ],
        'success' => [
            204,
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\AplazameSDK\\DTOs\\Error',
                'schemaNullable' => false,
                'mediaType' => 'application/vnd.aplazame.v1+json',
            ],
            401 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            403 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            404 => [
                'type' => null,
                'schemaNullable' => false,
            ],
        ],
        'requestBody' => [
            'type' => '\\AplazameSDK\\Collections\\HistoryItemArray',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Send the customer's purchase history
     */
    public function post(string $orderId, \AplazameSDK\Collections\HistoryItemArray $body): void
    {
        $this->executeInputs(self::operation(self::POST), path: ['orderId' => $orderId], body: $body);
        return;
    }
}
