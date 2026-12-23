<?php
declare(strict_types=1);

namespace TheMealDbSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \TheMealDbSDK\TheMealDbSDK;
use \TheMealDbSDK\DTOs\Search;
use \TheMealDbSDK\Query\GetLookupPhpQuery;

final class LookupApi extends TheMealDbSDK
{
    public static function get(
        ?GetLookupPhpQuery $query = null,
        ?Connector $connector = null,
    ): Search {
        return self::call(
            method: Methods::GET,
            uri: '/lookup.php',
            query: $query,
            auth: [],
            responses: [200 => Search::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
