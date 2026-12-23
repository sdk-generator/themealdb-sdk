<?php
declare(strict_types=1);

namespace TheMealDbSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \TheMealDbSDK\TheMealDbSDK;
use \TheMealDbSDK\DTOs\Search;

final class RandomApi extends TheMealDbSDK
{
    public static function get(
        ?Connector $connector = null,
    ): Search {
        return self::call(
            method: Methods::GET,
            uri: '/random.php',
            auth: [],
            responses: [200 => Search::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
