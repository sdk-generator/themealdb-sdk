<?php

declare(strict_types=1);

namespace TheMealDbSDK\Params\Query\Lookup;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?int $i;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $i = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($i !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->i = $i;
        }
        $this->validateLevel('request');
    }
}
