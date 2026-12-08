<?php

declare(strict_types=1);

namespace TheMealDbSDK;

final class Filter extends \TheMealDbSDK\ThemealdbComSDK
{
    /** GET /filter.php [operationId: getFilterPhp] */
    /**
     * GET /filter.php
     */
    public static function get(?\TheMealDbSDK\Params\Query\Filter\Get $query = null): \TheMealDbSDK\DTOs\Search
    {
        return self::client()->resource(\TheMealDbSDK\Resources\Filter::class)->get($query);
    }
}
