<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \SDKRuntime\Connector;
use \TheMealDbSDK\Api\SearchApi;
use \TheMealDbSDK\Query\Search\Get as MealQuery;

$connector = new Connector(SearchApi::SERVERS[0]['url'], http_errors: true);

$query = new MealQuery(['s' => 'Arrabiata']);
$result = SearchApi::get($query, connector: $connector);
foreach ($result->meals ?? [] as $meal) {
    echo $meal->strMeal, "\n";
}
