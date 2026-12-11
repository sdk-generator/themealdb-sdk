<?php

declare(strict_types=1);

namespace TheMealDbSDK\Params\Query\Search;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $f;
    public ?string $s;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $f = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $s = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($f !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->f = $f;
        }
        if ($s !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->s = $s;
        }
        $this->validateLevel('request');
    }
}
