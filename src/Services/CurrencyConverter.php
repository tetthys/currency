<?php

declare(strict_types=1);

namespace Tetthys\Currency\Services;

use Tetthys\Currency\Contracts\ExchangeRateProviderInterface;

/**
 * Fixed-scale currency converter using per-USD rates.
 */
final class CurrencyConverter
{
    public function __construct(
        private readonly ExchangeRateProviderInterface $provider,
        private ?string $amount = null,
        private ?string $from = null,
        private ?string $to = null,
        private int $scale = 2,
    ) {}

    public function amount(string $amount): self
    {
        $this->amount = $amount;
        return $this;
    }
    public function from(string $from): self
    {
        $this->from = strtoupper($from);
        return $this;
    }
    public function to(string $to): self
    {
        $this->to = strtoupper($to);
        return $this;
    }
    public function scale(int $scale): self
    {
        $this->scale = $scale;
        return $this;
    }

    public function convert(): string
    {
        if (!$this->amount || !$this->from || !$this->to) {
            throw new \InvalidArgumentException('amount, from, and to are required.');
        }

        if ($this->from === $this->to) {
            return bcadd($this->amount, '0', $this->scale);
        }

        if ($this->from === 'USD') {
            $rate = $this->provider->getPerUsd($this->to);
            return bcmul($this->amount, $rate, $this->scale);
        }

        $fromRate = $this->provider->getPerUsd($this->from);
        $usd = bcdiv($this->amount, $fromRate, $this->scale);

        return $this->to === 'USD'
            ? $usd
            : bcmul($usd, $this->provider->getPerUsd($this->to), $this->scale);
    }
}
