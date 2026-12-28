# TheMealDB SDK for PHP: operations

## DTO imports

In the Runtime 4 preview, named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Item`](../src/DTOs/Search/Meals/Item.php) in this SDK.

```php
use \TheMealDbSDK\DTOs\Search\Meals\Item;
```

## Runtime 4 preview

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

## Runtime 3 operations for 0.4.0

6 operations. Each is a static method of a facade class (`TheMealDbSDK\...`); configure the SDK once with `ThemealdbComSDK::configure()`, then call them. The same operations are available on a connection object: `Client::connect($configuration)->resource(Resources\...::class)`.

| Operation | HTTP | Path | Call |
| --- | --- | --- | --- |
| GET /categories.php | GET | `/categories.php` | `Categories::get()` |
| GET /filter.php | GET | `/filter.php` | `Filter::get()` |
| GET /list.php | GET | `/list.php` | `ListResource::get()` |
| GET /lookup.php | GET | `/lookup.php` | `Lookup::get()` |
| GET /random.php | GET | `/random.php` | `Random::get()` |
| GET /search.php | GET | `/search.php` | `Search::get()` |
