<?php
declare(strict_types=1);

namespace TheMealDbSDK\Query\Search;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $f;

    public string $s;
}
