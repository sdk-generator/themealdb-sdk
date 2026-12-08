<?php

declare(strict_types=1);

namespace TheMealDbSDK\Params\Query\Lookup;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'i' => 'i',
        ],
    ];

    public ?int $i;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $i = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($i !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->i = $i;
        }
        $this->validateLevel('request');
    }
}
