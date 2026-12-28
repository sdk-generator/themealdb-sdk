# TheMealDB SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/themealdb-sdk.svg)](https://packagist.org/packages/sdk-generator/themealdb-sdk)

**Recipes from TheMealDB as typed PHP, generated from a recorded browser session.**

Search meals by name or first letter, look one up, get a random one, list categories, areas and ingredients, and filter by them, from [TheMealDB](https://www.themealdb.com/api.php) and its free test key.

> Unofficial. Not affiliated with, endorsed by or supported by TheMealDB. See [NOTICE.md](NOTICE.md).

## Install

Version `0.5.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/themealdb-sdk:^0.5.0"
```

## Quick start

Find recipes by name using the public development key included in the server URL.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \SDKRuntime\Connector;
use \TheMealDbSDK\Api\SearchApi;
use \TheMealDbSDK\Query\Search\Get as MealQuery;

$connector = new Connector(SearchApi::SERVERS[0]['url'], http_errors: true);

$query = new MealQuery(['s' => 'Arrabiata']);
$result = SearchApi::get($query, connector: $connector);
foreach ($result->meals ?? [] as $meal) {
    echo $meal->strMeal, "\n";
}
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 6 calls and their signatures.

## Upgrading from 0.4.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/themealdb-sdk/blob/v0.4.0/README.md) covers the earlier release.

- Import resources from `TheMealDbSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\TheMealDbSDK\TheMealDbSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.

See the [recipe example](docs/OPERATIONS.md#operation-example) for lookup and empty results.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

6 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `categories.php` | 1 |
| `filter.php` | 1 |
| `list.php` | 1 |
| `lookup.php` | 1 |
| `random.php` | 1 |
| `search.php` | 1 |

## Good to know

- The address includes TheMealDB's public test key `1` (`/api/json/v1/1`), meant for development. For production, TheMealDB asks supporters for a key: pass the URL with your own key to the connector.
- Generated from what the capture shows: an endpoint or field not used in it is not in the SDK, and no field is required.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://www.themealdb.com/api.php)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
