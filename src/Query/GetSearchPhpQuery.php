<?php
declare(strict_types=1);

namespace TheMealDbSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetSearchPhpQuery extends QueryParams
{
    public string $f;

    public string $s;
}
