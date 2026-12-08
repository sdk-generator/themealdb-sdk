<?php

declare(strict_types=1);

namespace TheMealDbSDK;

final class ListResource extends \TheMealDbSDK\ThemealdbComSDK
{
    /** GET /list.php [operationId: getListPhp] */
    /**
     * GET /list.php
     */
    public static function get(?\TheMealDbSDK\Params\Query\ListResource\Get $query = null): \TheMealDbSDK\DTOs\Search
    {
        return self::client()->resource(\TheMealDbSDK\Resources\ListResource::class)->get($query);
    }
}
