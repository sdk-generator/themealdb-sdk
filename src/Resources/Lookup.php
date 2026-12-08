<?php

declare(strict_types=1);

namespace TheMealDbSDK\Resources;

final class Lookup extends \TheMealDbSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/lookup.php',
        'responseType' => '\\TheMealDbSDK\\DTOs\\Search',
    ];

    /**
     * GET /lookup.php
     */
    public function get(?\TheMealDbSDK\Params\Query\Lookup\Get $query = null): \TheMealDbSDK\DTOs\Search
    {
        /** @var \TheMealDbSDK\DTOs\Search $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
