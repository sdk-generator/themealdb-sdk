<?php
declare(strict_types=1);

namespace SdkTests;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use TheMealDbSDK\Configuration;
use TheMealDbSDK\ThemealdbComSDK;

/** The SDK sends what the recorded session sent and reads what the API answered (`contract/themealdb.har`), with no network. */
final class RecordedAnswersTest extends TestCase
{
    /** @var list<string> */
    private static array $sent = [];

    public static function setUpBeforeClass(): void
    {
        $archive = json_decode((string) file_get_contents(__DIR__ . '/../contract/themealdb.har'), true, 512, JSON_THROW_ON_ERROR);
        $answers = [];
        foreach ($archive['log']['entries'] as $entry) {
            $answers[$entry['request']['method'] . ' ' . $entry['request']['url']] = $entry['response'];
        }
        $configuration = new Configuration();
        $configuration->httpClient = new class ($answers) implements ClientInterface {
            /** @param array<string, array<string, mixed>> $answers */
            public function __construct(private array $answers) {}

            public function sendRequest(RequestInterface $request): ResponseInterface
            {
                RecordedAnswersTest::record($request->getMethod() . ' ' . $request->getUri());
                $answer = $this->answers[$request->getMethod() . ' ' . $request->getUri()] ?? null;
                return $answer === null
                    ? new Response(599, [], 'not recorded')
                    : new Response($answer['status'], ['Content-Type' => $answer['content']['mimeType']], $answer['content']['text']);
            }
        };
        ThemealdbComSDK::configure($configuration);
    }

    public static function record(string $call): void
    {
        self::$sent[] = $call;
    }

    public function testSearchLookupAndCategories(): void
    {
        $params = new \TheMealDbSDK\Params\Query\Search\Get(s: 'Arrabiata');
        $meals = \TheMealDbSDK\Search::get($params)->meals;
        self::assertNotNull($meals);
        self::assertSame('Spicy Arrabiata Penne', $meals[0]->strMeal);

        $lookup = new \TheMealDbSDK\Params\Query\Lookup\Get(i: 52772);
        $meal = \TheMealDbSDK\Lookup::get($lookup)->meals[0] ?? null;
        self::assertNotNull($meal);
        self::assertSame('52772', $meal->idMeal);

        self::assertGreaterThan(0, count(\TheMealDbSDK\Categories::get()->categories));
        self::assertNull(\TheMealDbSDK\Search::get(new \TheMealDbSDK\Params\Query\Search\Get(s: 'zzzznotfound'))->meals, 'no meal is null, as the API answers');
        self::assertSame('GET https://www.themealdb.com/api/json/v1/1/search.php?s=Arrabiata', self::$sent[0]);
    }
}
