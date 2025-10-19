<?php

declare(strict_types=1);

namespace Tetthys\Currency\Contracts;

/**
 * Provides "per USD" exchange rate.
 * Example: getPerUsd('KRW') => "1380.00"
 */
interface ExchangeRateProviderInterface
{
    public function getPerUsd(string $currency): string;
}
