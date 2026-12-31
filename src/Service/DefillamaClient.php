<?php

namespace Wexample\SymfonyRemoteDefillama\Service;

use DateTimeImmutable;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Wexample\PhpApi\Common\ClientOptions;
use Wexample\PhpRemote\Class\RemoteStatus;
use Wexample\PhpRemote\Exception\RemoteException;
use Wexample\SymfonyRemote\Class\AbstractHttpRemote;
use Wexample\SymfonyRemoteDefillama\Class\StablecoinSupply;

/**
 * What DeFiLlama counts of the money held on the blockchains: how much of the
 * stablecoins circulates, a figure a day since November 2017. No key.
 *
 * Its past is not what it said then: a coin it starts counting joins every day
 * it existed, a mistake is mended back to its first day. Two days are compared
 * within one answer, never one read yesterday with one read today.
 */
class DefillamaClient extends AbstractHttpRemote
{
    public const string KEY = 'defillama';

    public const string DEFAULT_URL = 'https://stablecoins.llama.fi';

    /** The coins held to the dollar, as it names them; those held to the euro are `peggedEUR`. */
    public const string DOLLAR = 'peggedUSD';

    private const string SUPPLY = '/stablecoincharts/all';

    public function __construct(
        HttpClientInterface $httpClient,
        string $userAgent,
        private readonly string $url = self::DEFAULT_URL,
        ClientOptions $options = new ClientOptions(timeout: 30, retries: 3, retryDelay: 5),
    ) {
        parent::__construct($httpClient, $options, ['User-Agent' => $userAgent]);
    }

    public function getKey(): string
    {
        return self::KEY;
    }

    public function getLabel(): string
    {
        return 'DeFiLlama (stablecoins)';
    }

    protected function probe(): RemoteStatus
    {
        return RemoteStatus::up(sprintf('Last figure: of %s.', array_last($this->getStablecoinSupply())->day->format('Y-m-d')));
    }

    /**
     * How much of the coins held to a currency circulates, all of them and on
     * every chain together.
     *
     * @param string $peg what they are held to, as DeFiLlama names it
     *
     * @return non-empty-list<StablecoinSupply> by day, from the first such a coin existed, oldest first
     *
     * @throws RemoteException
     */
    public function getStablecoinSupply(string $peg = self::DOLLAR): array
    {
        $supply = [];

        foreach ($this->requestJson('GET', $this->url.self::SUPPLY) as $row) {
            if (! isset($row['date'], $row['totalCirculatingUSD'])) {
                throw new RemoteException(self::KEY, 'A day says nothing of its date or of what circulates: the format changed.');
            }

            if (isset($row['totalCirculatingUSD'][$peg])) {
                $supply[] = new StablecoinSupply(new DateTimeImmutable('@'.$row['date']), (float) $row['totalCirculatingUSD'][$peg]);
            }
        }

        return [] === $supply ? throw new RemoteException(self::KEY, sprintf('It counts no stablecoin held to "%s".', $peg)) : $supply;
    }
}
