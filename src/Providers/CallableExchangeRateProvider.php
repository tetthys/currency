<?php

declare(strict_types=1);

namespace Tetthys\Currency\Providers;

use Tetthys\Currency\Contracts\ExchangeRateProviderInterface;

/**
 * Minimal adapter wrapping a closure-based resolver.
 */
final class CallableExchangeRateProvider implements ExchangeRateProviderInterface
{
    /**
     * @param \Closure(string): non-empty-string $resolver
     */
    public function __construct(private readonly \Closure $resolver) {}

    public function getPerUsd(string $currency): string
    {
        /** @var non-empty-string */
        return ($this->resolver)(strtoupper($currency));
    }
}
