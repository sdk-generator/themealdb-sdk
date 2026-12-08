<?php

declare(strict_types=1);

namespace TheMealDbSDK\Resources;

final class Search extends \TheMealDbSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/search.php',
        'responseType' => '\\TheMealDbSDK\\DTOs\\Search',
    ];

    /**
     * GET /search.php
     */
    public function get(?\TheMealDbSDK\Params\Query\Search\Get $query = null): \TheMealDbSDK\DTOs\Search
    {
        /** @var \TheMealDbSDK\DTOs\Search $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
