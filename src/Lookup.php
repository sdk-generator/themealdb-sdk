<?php

declare(strict_types=1);

namespace TheMealDbSDK;

final class Lookup extends \TheMealDbSDK\ThemealdbComSDK
{
    /** GET /lookup.php [operationId: getLookupPhp] */
    /**
     * GET /lookup.php
     */
    public static function get(?\TheMealDbSDK\Params\Query\Lookup\Get $query = null): \TheMealDbSDK\DTOs\Search
    {
        return self::client()->resource(\TheMealDbSDK\Resources\Lookup::class)->get($query);
    }
}
