# TheMealDB SDK for PHP: operations

[All 6 operations](#operation-index) are available under `TheMealDbSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Item`](../src/DTOs/Search/Meals/Item.php) in this SDK.

```php
use \TheMealDbSDK\DTOs\Search\Meals\Item;
```

## Operation example

The recorded search endpoint returns `null` for `meals` when there are no matches. Use an empty iterable as a fallback if you only need to display the results.

```php
use \SDKRuntime\Connector;
use \TheMealDbSDK\Api\SearchApi;
use \TheMealDbSDK\Query\Search\Get as SearchQuery;

$connector = new Connector(SearchApi::SERVERS[0]['url'], http_errors: true);
$query = new SearchQuery(['s' => 'Arrabiata']);
$meals = SearchApi::get($query, $connector)->meals;

foreach ($meals ?? [] as $meal) {
    echo $meal->strMeal, PHP_EOL;
}
```

See the [generated API classes](../src/Api) and [offline tests](../Tests/RecordedAnswersTest.php).

## Operation index

| Operation | HTTP | Path | Method under `TheMealDbSDK\Api` |
| --- | --- | --- | --- |
| GET /categories.php | GET | `/categories.php` | [`CategoriesApi::get()`](../src/Api/CategoriesApi.php#L14) |
| GET /filter.php | GET | `/filter.php` | [`FilterApi::get()`](../src/Api/FilterApi.php#L15) |
| GET /list.php | GET | `/list.php` | [`ListModelApi::get()`](../src/Api/ListModelApi.php#L15) |
| GET /lookup.php | GET | `/lookup.php` | [`LookupApi::get()`](../src/Api/LookupApi.php#L15) |
| GET /random.php | GET | `/random.php` | [`RandomApi::get()`](../src/Api/RandomApi.php#L14) |
| GET /search.php | GET | `/search.php` | [`SearchApi::get()`](../src/Api/SearchApi.php#L15) |
