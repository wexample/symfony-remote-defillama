# symfony-remote-defillama

Version: 2.0.0

The money held in stablecoins, as DeFiLlama counts it, as a symfony-remote: a figure a day since November 2017, by the currency they are held to

## Table of Contents

- [Installation](#installation)
- [Introduction](#introduction)

## Installation

```php
// config/bundles.php
Wexample\SymfonyRemote\WexampleSymfonyRemoteBundle::class => ['all' => true],
Wexample\SymfonyRemoteDefillama\WexampleSymfonyRemoteDefillamaBundle::class => ['all' => true],
```

No key, and nothing to configure:

```yaml
# config/packages/wexample_symfony_remote_defillama.yaml — every value optional
wexample_symfony_remote_defillama:
  user_agent: 'my-app/1.0'
  options: { timeout: 30, retries: 3, retry_delay: 5 }    # php-api ClientOptions, in seconds
```

`symfony-remote-defillama` reads how much money is held in stablecoins, as DeFiLlama counts it: every coin held to the dollar — USDT, USDC, DAI and the others —, on every chain together, a figure a day since November 2017. The coins held to the euro, or to another currency, are counted apart.

The past it gives is the one it knows today, not the one it told then: what an application may compare, and what it may not, is told in `usage/overview`.

`DefillamaClient` is a `symfony-remote`: `remote:status` says of which day the last figure is.
