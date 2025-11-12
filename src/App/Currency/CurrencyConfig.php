<?php

declare(strict_types=1);

namespace App\Currency;

final class CurrencyConfig
{
    private string $code;
    private string $name;
    private bool $supportsBuying;
    private float $buyDifference;
    private float $sellDifference;

    public function __construct(
        string $code,
        string $name,
        bool $supportsBuying,
        float $buyDifference,
        float $sellDifference
    ) {
        $this->code = strtoupper($code);
        $this->name = $name;
        $this->supportsBuying = $supportsBuying;
        $this->buyDifference = $buyDifference;
        $this->sellDifference = $sellDifference;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function supportsBuying(): bool
    {
        return $this->supportsBuying;
    }

    /**
     * The absolute PLN difference between the NBP average rate and the buying rate.
     *
     * For currencies that are not bought, this will return a negative number, but the
     * caller should first check supportsBuying().
     */
    public function getBuyDifference(): float
    {
        return $this->buyDifference;
    }

    /**
     * The absolute PLN difference between the NBP average rate and the selling rate.
     */
    public function getSellDifference(): float
    {
        return $this->sellDifference;
    }
}


