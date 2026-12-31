<?php

namespace Wexample\SymfonyRemoteDefillama\Class;

use DateTimeImmutable;

/**
 * What the stablecoins held to one currency were worth together, all of those
 * in circulation, in the first hours of a day.
 */
final readonly class StablecoinSupply
{
    public function __construct(
        /** That day, at midnight UTC. */
        public DateTimeImmutable $day,
        /** In dollars, whatever currency they are held to. */
        public float $dollars,
    ) {
    }
}
