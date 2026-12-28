<?php
declare(strict_types=1);

namespace SdkTests;

use \GuzzleHttp\Psr7\Response;
use \PHPUnit\Framework\TestCase;
use \Psr\Http\Message\RequestInterface;
use \SDKClient\Transport\Transport;
use \SDKRuntime\Connector;
use \TheMealDbSDK\Api\{CategoriesApi, LookupApi, SearchApi};
use \TheMealDbSDK\Query\Lookup\Get as LookupQuery;
use \TheMealDbSDK\Query\Search\Get as SearchQuery;
use \TheMealDbSDK\TheMealDbSDK;

/** Replay the recorded HTTP exchanges from contract/themealdb.har. */
final class RecordedAnswersTest extends TestCase
{
    /** @var list<string> */
    private array $sent = [];
    private Connector $connector;

    protected function setUp(): void
    {
        $archive = json_decode((string) file_get_contents(__DIR__ . '/../contract/themealdb.har'), true, 512, JSON_THROW_ON_ERROR);
        $answers = [];
        foreach ($archive['log']['entries'] as $entry) {
            $answers[$entry['request']['method'] . ' ' . $entry['request']['url']] = $entry['response'];
        }

        $transport = $this->createStub(Transport::class);
        $transport->method('send')->willReturnCallback(function (RequestInterface $request) use ($answers): Response {
            $call = $request->getMethod() . ' ' . $request->getUri();
            $this->sent[] = $call;
            self::assertArrayHasKey($call, $answers);
            $answer = $answers[$call];
            return new Response($answer['status'], ['Content-Type' => $answer['content']['mimeType']], $answer['content']['text']);
        });
        $this->connector = new Connector(TheMealDbSDK::SERVERS[0]['url'], http_errors: true, transport: $transport);
    }

    public function testSearchLookupAndCategories(): void
    {
        $params = new SearchQuery(['s' => 'Arrabiata']);
        $meals = SearchApi::get($params, $this->connector)->meals;
        self::assertNotNull($meals);
        self::assertSame('Spicy Arrabiata Penne', $meals[0]->strMeal);

        $lookup = new LookupQuery(['i' => 52772]);
        $meal = LookupApi::get($lookup, $this->connector)->meals[0] ?? null;
        self::assertNotNull($meal);
        self::assertSame('52772', $meal->idMeal);

        self::assertGreaterThan(0, count(CategoriesApi::get($this->connector)->categories));
        $missing = new SearchQuery(['s' => 'zzzznotfound']);
        self::assertNull(SearchApi::get($missing, $this->connector)->meals);
        self::assertSame([
            'GET https://www.themealdb.com/api/json/v1/1/search.php?s=Arrabiata',
            'GET https://www.themealdb.com/api/json/v1/1/lookup.php?i=52772',
            'GET https://www.themealdb.com/api/json/v1/1/categories.php',
            'GET https://www.themealdb.com/api/json/v1/1/search.php?s=zzzznotfound',
        ], $this->sent);
    }
}
