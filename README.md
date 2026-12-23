# TheMealDB SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/themealdb-sdk.svg)](https://packagist.org/packages/sdk-generator/themealdb-sdk)

**Recipes from TheMealDB as typed PHP, generated from a recorded browser session.**

Search meals by name or first letter, look one up, get a random one, list categories, areas and ingredients, and filter by them, from [TheMealDB](https://www.themealdb.com/api.php) and its free test key.

> Unofficial. Not affiliated with, endorsed by or supported by TheMealDB. See [NOTICE.md](NOTICE.md).

## Runtime 4 preview

Import [`Item`](docs/OPERATIONS.md#dto-imports) from `TheMealDbSDK\DTOs\Search\Meals`.

See the [Runtime 4 recipe search](docs/OPERATIONS.md#runtime-4-preview) for this branch. The rest of this guide describes version 0.4.0 on Runtime 3.

## Why this SDK

- **Generated from real traffic.** TheMealDB publishes no machine-readable description; the generator read an HTTP Archive of real calls and inferred the operations, parameters and models from it.
- Free test key built into the address: install and call.
- **Typed answers.** A meal is a `Meal` model, a search a list of them.
- **Generated from a recorded browser session (HAR), never edited by hand.** `src/` is produced by [sdk-generator](https://github.com/sdk-generator/sdk-generator) from the HTTP Archive (HAR) of real calls described in [contract/SOURCE.md](contract/SOURCE.md), on top of the shared [sdk-runtime](https://github.com/sdk-generator/sdk-runtime): when the source changes you regenerate, you do not patch.
- **Typed end to end.** 6 operations with typed inputs and responses. A request is a model whose fields are checked where you assign them (PHP 8.4 property hooks); an answer is a model; a list is a typed collection. PHPStan at the maximum level reports no error on the whole SDK.
- **One way to fail.** An HTTP answer the contract does not declare as success is an `ApiException` that keeps the raw response and, when the API documents it, the decoded error as a model. Network failures keep their own type.
- **Production controls included.** PSR-18 HTTP client (Guzzle by default), timeouts (30 s / 10 s by default), retries with `Retry-After`, redirect policy, middleware and per-environment servers, all in one `Configuration` object.

## Install

PHP 8.4 or later. The package uses sdk-runtime 3.x.

```bash
composer require sdk-generator/themealdb-sdk
```

## Quick start

```php
<?php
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
```

The same example is in [examples/quickstart.php](examples/quickstart.php). Every operation is listed in [docs/OPERATIONS.md](docs/OPERATIONS.md).

## What it covers

6 operations. The biggest areas:

| Area | Operations |
| --- | --- |
| `categories.php` | 1 |
| `filter.php` | 1 |
| `list.php` | 1 |
| `lookup.php` | 1 |
| `random.php` | 1 |
| `search.php` | 1 |

## Handling errors

```php
use SDKGenerator\Runtime\ApiException;

try {
    // ... any call from the quick start
} catch (ApiException $e) {
    echo $e->response->status, "\n";   // the HTTP status
    echo $e->response->body, "\n";     // the raw body, always kept
    var_dump($e->error);                // the decoded error model, when the API documents one
}
```

## Configuration

`Configuration` is the only place to set anything: `baseUrl`, `securityCredentials`, `headers`, `timeout`, `connectTimeout`, `retryPolicy`, `redirectPolicy`, `middleware`, `httpClient` (any PSR-18 client), `serverVariables`. Use `Client::connect($configuration)` instead of the static facades when you need several independent connections.

## Good to know

- The address includes TheMealDB's public test key `1` (`/api/json/v1/1`), meant for development. For production, TheMealDB asks supporters for a key: set `$configuration->baseUrl` to the address with yours.
- Generated from what the capture shows: an endpoint or field not used in it is not in the SDK, and no field is required.
- The public SDK follows the API contract. Pin a compatible version and review the changelog before upgrading.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://www.themealdb.com/api.php)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
