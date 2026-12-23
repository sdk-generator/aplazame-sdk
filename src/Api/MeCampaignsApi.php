<?php
declare(strict_types=1);

namespace AplazameSDK\Api;

use \UnexpectedValueException;
use \AplazameSDK\AplazameSDK;
use \AplazameSDK\DTOs\{Campaign, CampaignInput, CampaignList, CampaignPatch, Error};
use \AplazameSDK\Query\ListCampaignsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MeCampaignsApi extends AplazameSDK
{
    public static function get(
        ?ListCampaignsQuery $query = null,
        ?Connector $connector = null,
    ): CampaignList {
        /** @var CampaignList $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/me/campaigns',
            query: $query,
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [200 => CampaignList::class, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CampaignInput $body,
        ?Connector $connector = null,
    ): Campaign {
        /** @var Campaign $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/me/campaigns',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [201 => Campaign::class, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCampaignId(
        string $campaignId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/me/campaigns/{campaignId}',
            path: new UriParams(['campaignId' => $campaignId]),
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [204 => null, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByCampaignId(
        string $campaignId,
        ?Connector $connector = null,
    ): Campaign {
        /** @var Campaign $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/me/campaigns/{campaignId}',
            path: new UriParams(['campaignId' => $campaignId]),
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [200 => Campaign::class, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchByCampaignId(
        string $campaignId,
        CampaignPatch $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PATCH,
            uri: '/me/campaigns/{campaignId}',
            path: new UriParams(['campaignId' => $campaignId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [204 => null, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    public static function putByCampaignId(
        string $campaignId,
        CampaignInput $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PUT,
            uri: '/me/campaigns/{campaignId}',
            path: new UriParams(['campaignId' => $campaignId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'privateKey' => [],
                ],
            ],
            responses: [204 => null, 400 => Error::class, 401 => null, 403 => null, 404 => null],
            connector: self::connection($connector),
        );
    }
}
