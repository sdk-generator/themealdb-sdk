<?php
declare(strict_types=1);

namespace TheMealDbSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \TheMealDbSDK\TheMealDbSDK;
use \TheMealDbSDK\DTOs\Categories\Get\Response200;

final class CategoriesApi extends TheMealDbSDK
{
    public static function get(
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/categories.php',
            auth: [],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
