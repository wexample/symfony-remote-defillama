<?php

namespace Wexample\SymfonyRemoteDefillama\Tests\Unit;

use PHPUnit\Framework\TestCase;
use ReflectionProperty;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Wexample\PhpApi\Common\ClientOptions;
use Wexample\PhpRemote\Exception\RemoteException;
use Wexample\SymfonyRemote\Tests\Traits\TestCase\RemoteTestCaseTrait;
use Wexample\SymfonyRemoteDefillama\Class\StablecoinSupply;
use Wexample\SymfonyRemoteDefillama\DependencyInjection\WexampleSymfonyRemoteDefillamaExtension;
use Wexample\SymfonyRemoteDefillama\Service\DefillamaClient;

class DefillamaClientTest extends TestCase
{
    use RemoteTestCaseTrait;

    /** Three days as DeFiLlama writes them: the first coins held to the euro come on the second. */
    private const array DAYS = [
        ['date' => '1798502400', 'totalCirculating' => ['peggedUSD' => 279491750612.4], 'totalCirculatingUSD' => ['peggedUSD' => 279048019154.02]],
        ['date' => '1798588800', 'totalCirculating' => ['peggedUSD' => 279141800012.1, 'peggedEUR' => 1278000000], 'totalCirculatingUSD' => ['peggedUSD' => 278698626818.5, 'peggedEUR' => 1501650000]],
        ['date' => '1798675200', 'totalCirculating' => ['peggedUSD' => 279085403469.73, 'peggedEUR' => 1278339138.26], 'totalCirculatingUSD' => ['peggedUSD' => 278641983093, 'peggedEUR' => 1502048487.46]],
    ];

    /** @var list<string> */
    private array $asked = [];

    /**
     * @param list<array<string, mixed>> $days
     */
    private function client(array $days = self::DAYS): DefillamaClient
    {
        return self::build(new MockHttpClient(function (string $method, string $url) use ($days): MockResponse {
            $this->asked[] = $url;

            return new JsonMockResponse($days);
        }));
    }

    private static function build(HttpClientInterface $httpClient): DefillamaClient
    {
        return new DefillamaClient($httpClient, 'test/1.0', options: new ClientOptions(retries: 1, retryDelay: 0));
    }

    /**
     * @param list<StablecoinSupply> $supply
     *
     * @return array<string, float>
     */
    private static function byDay(array $supply): array
    {
        return array_combine(
            array_map(static fn (StablecoinSupply $one): string => $one->day->format('Y-m-d H:i e'), $supply),
            array_map(static fn (StablecoinSupply $one): float => $one->dollars, $supply)
        );
    }

    public function testItFollowsTheNormOfTheRemotes(): void
    {
        $this->assertRemoteIsNamed(self::build(new MockHttpClient([])));
        $this->assertRemoteChecksOnce(self::build(...));
        $this->assertSame('Last figure: of 2026-12-31.', $this->client()->checkStatus()->message);
    }

    public function testADaySaysWhatTheCoinsHeldToTheDollarAreWorth(): void
    {
        $this->assertSame(
            ['2026-12-29 00:00 +00:00' => 279048019154.02, '2026-12-30 00:00 +00:00' => 278698626818.5, '2026-12-31 00:00 +00:00' => 278641983093.0],
            self::byDay($this->client()->getStablecoinSupply())
        );
        $this->assertSame(['https://stablecoins.llama.fi/stablecoincharts/all'], $this->asked);
    }

    public function testAnotherCurrencyStartsWithItsFirstCoin(): void
    {
        $this->assertSame(
            ['2026-12-30 00:00 +00:00' => 1501650000.0, '2026-12-31 00:00 +00:00' => 1502048487.46],
            self::byDay($this->client()->getStablecoinSupply('peggedEUR'))
        );
    }

    public function testACurrencyWithoutACoinIsSaid(): void
    {
        $this->expectException(RemoteException::class);
        $this->expectExceptionMessage('"peggedXXX"');
        $this->client()->getStablecoinSupply('peggedXXX');
    }

    public function testAFieldMissingIsAChangedFormat(): void
    {
        $this->expectException(RemoteException::class);
        $this->expectExceptionMessage('the format changed');
        $this->client([['date' => '1798675200', 'circulating' => ['peggedUSD' => 1]]])->getStablecoinSupply();
    }

    public function testTheExtensionBuildsItFromTheBundlesConfiguration(): void
    {
        $client = $this->buildRemoteService(new WexampleSymfonyRemoteDefillamaExtension(), DefillamaClient::class, ['user_agent' => 'app/2.0', 'options' => ['retries' => 4]]);

        $this->assertEquals(new ClientOptions(timeout: 30, retries: 4, retryDelay: 5), new ReflectionProperty($client, 'options')->getValue($client));
        $this->assertSame(['User-Agent' => 'app/2.0'], new ReflectionProperty($client, 'headers')->getValue($client));
    }
}
