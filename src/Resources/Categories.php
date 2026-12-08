<?php

declare(strict_types=1);

namespace TheMealDbSDK\Resources;

final class Categories extends \TheMealDbSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/categories.php',
        'responseType' => '\\TheMealDbSDK\\Responses\\Categories\\Get',
    ];

    /**
     * GET /categories.php
     */
    public function get(): \TheMealDbSDK\Responses\Categories\Get
    {
        /** @var \TheMealDbSDK\Responses\Categories\Get $result */
        $result = $this->executeInputs(self::operation(self::GET));
        return $result;
    }
}
