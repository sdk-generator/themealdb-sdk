<?php

declare(strict_types=1);

namespace TheMealDbSDK\Resources;

final class Filter extends \TheMealDbSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/filter.php',
        'responseType' => '\\TheMealDbSDK\\DTOs\\Search',
    ];

    /**
     * GET /filter.php
     */
    public function get(?\TheMealDbSDK\Params\Query\Filter\Get $query = null): \TheMealDbSDK\DTOs\Search
    {
        /** @var \TheMealDbSDK\DTOs\Search $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
