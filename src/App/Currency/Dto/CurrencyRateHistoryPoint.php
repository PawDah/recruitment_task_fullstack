<?php

declare(strict_types=1);

namespace App\Currency\Dto;

final class CurrencyRateHistoryPoint
{
    private string $date;
    private float $averageRate;
    private ?float $buyRate;
    private float $sellRate;

    public function __construct(string $date, float $averageRate, ?float $buyRate, float $sellRate)
    {
        $this->date = $date;
        $this->averageRate = $averageRate;
        $this->buyRate = $buyRate;
        $this->sellRate = $sellRate;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function getAverageRate(): float
    {
        return $this->averageRate;
    }

    public function getBuyRate(): ?float
    {
        return $this->buyRate;
    }

    public function getSellRate(): float
    {
        return $this->sellRate;
    }

    /**
     * @return array{date: string, averageRate: float, buyRate: ?float, sellRate: float}
     */
    public function toArray(): array
    {
        return [
            'date' => $this->date,
            'averageRate' => $this->averageRate,
            'buyRate' => $this->buyRate,
            'sellRate' => $this->sellRate,
        ];
    }
}


