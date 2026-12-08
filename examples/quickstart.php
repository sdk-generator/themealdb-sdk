<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use TheMealDbSDK\Configuration;
use TheMealDbSDK\Params\Query\Search\Get as SearchParams;
use TheMealDbSDK\Search;
use TheMealDbSDK\ThemealdbComSDK;

ThemealdbComSDK::configure(new Configuration());

$params = new SearchParams(s: 'Arrabiata');
$result = Search::get($params);
foreach ($result->meals ?? [] as $meal) {
    echo $meal->strMeal, ' (', $meal->strCategory, ")\n";
}
