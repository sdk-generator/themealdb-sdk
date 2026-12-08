<?php

declare(strict_types=1);

namespace TheMealDbSDK;

final class Search extends \TheMealDbSDK\ThemealdbComSDK
{
    /** GET /search.php [operationId: getSearchPhp] */
    /**
     * GET /search.php
     */
    public static function get(?\TheMealDbSDK\Params\Query\Search\Get $query = null): \TheMealDbSDK\DTOs\Search
    {
        return self::client()->resource(\TheMealDbSDK\Resources\Search::class)->get($query);
    }
}
