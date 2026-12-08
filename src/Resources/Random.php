<?php

declare(strict_types=1);

namespace TheMealDbSDK\Resources;

final class Random extends \TheMealDbSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/random.php',
        'responseType' => '\\TheMealDbSDK\\DTOs\\Search',
    ];

    /**
     * GET /random.php
     */
    public function get(): \TheMealDbSDK\DTOs\Search
    {
        /** @var \TheMealDbSDK\DTOs\Search $result */
        $result = $this->executeInputs(self::operation(self::GET));
        return $result;
    }
}
