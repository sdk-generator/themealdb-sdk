<?php

declare(strict_types=1);

namespace TheMealDbSDK\Params\Query\ListResource;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'a' => 'a',
            'c' => 'c',
            'i' => 'i',
        ],
    ];

    public ?string $a;
    public ?string $c;
    public ?string $i;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $a = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $c = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $i = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($a !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->a = $a;
        }
        if ($c !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->c = $c;
        }
        if ($i !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->i = $i;
        }
        $this->validateLevel('request');
    }
}
