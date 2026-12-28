# Aplazame SDK for PHP: operations

[All 23 operations](#operation-index) are available under `AplazameSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## Enum imports

Import the enum declared on the field. Related operations can share a type when they use the same schema. For example, [`ProductType`](../src/Enums/ProductType.php) is imported as follows.

```php
use \AplazameSDK\Enums\ProductType;
```

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Address`](../src/DTOs/Customer/Address.php) in this SDK.

```php
use \AplazameSDK\DTOs\Customer\Address;
```

## Operation index

| Operation | HTTP | Path | Method under `AplazameSDK\Api` |
| --- | --- | --- | --- |
| Create a checkout (installments by default; product.type selects pay_later or pay_in_4) | POST | `/checkout` | [`CheckoutApi::post()`](../src/Api/CheckoutApi.php#L14) |
| POS: create a checkout | POST | `/checkout/offline` | [`Checkout\OfflineApi::post()`](../src/Api/Checkout/OfflineApi.php#L14) |
| POS: checkout status | GET | `/checkout/{checkoutId}/status` | [`Checkout\ByCheckoutId\StatusApi::getByCheckoutId()`](../src/Api/Checkout/ByCheckoutId/StatusApi.php#L15) |
| List financing campaigns | GET | `/me/campaigns` | [`Me\CampaignsApi::get()`](../src/Api/Me/CampaignsApi.php#L16) |
| Create a financing campaign | POST | `/me/campaigns` | [`Me\CampaignsApi::post()`](../src/Api/Me/CampaignsApi.php#L36) |
| Delete a campaign | DELETE | `/me/campaigns/{campaignId}` | [`Me\CampaignsApi::deleteByCampaignId()`](../src/Api/Me/CampaignsApi.php#L57) |
| Campaign details | GET | `/me/campaigns/{campaignId}` | [`Me\CampaignsApi::getByCampaignId()`](../src/Api/Me/CampaignsApi.php#L75) |
| Partially edit a campaign | PATCH | `/me/campaigns/{campaignId}` | [`Me\CampaignsApi::patchByCampaignId()`](../src/Api/Me/CampaignsApi.php#L95) |
| Edit a campaign | PUT | `/me/campaigns/{campaignId}` | [`Me\CampaignsApi::putByCampaignId()`](../src/Api/Me/CampaignsApi.php#L116) |
| List orders (filters go in the query as `property-lookup=value`, e.g. `id-startswith=e791f | GET | `/orders` | [`OrdersApi::get()`](../src/Api/OrdersApi.php#L17) |
| Order details | GET | `/orders/{orderId}` | [`OrdersApi::getByOrderId()`](../src/Api/OrdersApi.php#L37) |
| Partially edit an order | PATCH | `/orders/{orderId}` | [`OrdersApi::patchByOrderId()`](../src/Api/OrdersApi.php#L57) |
| Edit an order | PUT | `/orders/{orderId}` | [`OrdersApi::putByOrderId()`](../src/Api/OrdersApi.php#L78) |
| Cancel a confirmed order | POST | `/orders/{orderId}/cancel` | [`Orders\ByOrderId\CancelApi::postByOrderId()`](../src/Api/Orders/ByOrderId/CancelApi.php#L14) |
| Captures of an order | GET | `/orders/{orderId}/captures` | [`Orders\ByOrderId\CapturesApi::getByOrderId()`](../src/Api/Orders/ByOrderId/CapturesApi.php#L15) |
| Request a capture (only for the pay-in-15-days product, on a confirmed order) | POST | `/orders/{orderId}/captures` | [`Orders\ByOrderId\CapturesApi::postByOrderId()`](../src/Api/Orders/ByOrderId/CapturesApi.php#L35) |
| Refunds of a capture | GET | `/orders/{orderId}/captures/{captureId}/refunds` | [`Orders\ByOrderId\Captures\ByCaptureId\RefundsApi::getByOrderIdAndCaptureId()`](../src/Api/Orders/ByOrderId/Captures/ByCaptureId/RefundsApi.php#L15) |
| Refund a capture | POST | `/orders/{orderId}/captures/{captureId}/refunds` | [`Orders\ByOrderId\Captures\ByCaptureId\RefundsApi::postByOrderIdAndCaptureId()`](../src/Api/Orders/ByOrderId/Captures/ByCaptureId/RefundsApi.php#L35) |
| Send the customer's purchase history | POST | `/orders/{orderId}/history` | [`Orders\ByOrderId\HistoryApi::postByOrderId()`](../src/Api/Orders/ByOrderId/HistoryApi.php#L15) |
| Remaining amount that can be refunded | GET | `/orders/{orderId}/refund` | [`Orders\ByOrderId\RefundApi::getByOrderId()`](../src/Api/Orders/ByOrderId/RefundApi.php#L15) |
| Refund online financing | POST | `/orders/{orderId}/refund` | [`Orders\ByOrderId\RefundApi::postByOrderId()`](../src/Api/Orders/ByOrderId/RefundApi.php#L35) |
| Voids of an order | GET | `/orders/{orderId}/void` | [`Orders\ByOrderId\VoidModelApi::getByOrderId()`](../src/Api/Orders/ByOrderId/VoidModelApi.php#L15) |
| Void part of an order | POST | `/orders/{orderId}/void` | [`Orders\ByOrderId\VoidModelApi::postByOrderId()`](../src/Api/Orders/ByOrderId/VoidModelApi.php#L35) |
