<?php

declare(strict_types=1);

namespace TheMealDbSDK\Resources;

final class ListResource extends \TheMealDbSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/list.php',
        'responseType' => '\\TheMealDbSDK\\DTOs\\Search',
    ];

    /**
     * GET /list.php
     */
    public function get(?\TheMealDbSDK\Params\Query\ListResource\Get $query = null): \TheMealDbSDK\DTOs\Search
    {
        /** @var \TheMealDbSDK\DTOs\Search $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
