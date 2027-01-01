## How much is held

```php
$supply = $defillama->getStablecoinSupply();              // the coins held to the dollar
$euros = $defillama->getStablecoinSupply('peggedEUR');    // those held to the euro, in dollars too

foreach ($supply as $one) {
    $one->day;        // 2026-12-31 00:00 UTC
    $one->dollars;    // 278641983093.0
}
```

By day, oldest first; one request, whatever the currency. A day's figure is counted in its first hours, out around two in the morning UTC, and does not move with the rest of the day.

## Its past changes

DeFiLlama corrects what it told: a coin it starts counting joins every day it existed, a mistake is mended back to its first day. Read thirteen months apart, the figure of a same day had moved by 3.5 %, one correction alone by 2 % — a week really brings or takes 0.8 %, half of the time less.

So two figures are compared within **one answer**, never one read yesterday with one read today: that would take a coin newly counted for money coming in. An application that keeps the figures day after day carries on from the last one it kept by how much the source says it moved since, both told in the same answer.

The moves themselves hold: which way a week went was the same in every past answer compared with today's, but for weeks where next to nothing moved.

## When the format changes

A day without its date or its figures, a currency with no coin at all: a `RemoteException` says so. A day told for the other currencies alone is left out.
