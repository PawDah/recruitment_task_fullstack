<?php

declare(strict_types=1);

namespace App\Currency\Dto;

final class CurrencyRate
{
    private string $code;
    private string $name;
    private string $rateDate;
    private float $averageRate;
    private ?float $buyRate;
    private float $sellRate;

    public function __construct(
        string $code,
        string $name,
        string $rateDate,
        float $averageRate,
        ?float $buyRate,
        float $sellRate
    ) {
        $this->code = $code;
        $this->name = $name;
        $this->rateDate = $rateDate;
        $this->averageRate = $averageRate;
        $this->buyRate = $buyRate;
        $this->sellRate = $sellRate;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRateDate(): string
    {
        return $this->rateDate;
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
     * @return array{
     *     code: string,
     *     name: string,
     *     rateDate: string,
     *     averageRate: float,
     *     buyRate: ?float,
     *     sellRate: float
     * }
     */
    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'name' => $this->name,
            'rateDate' => $this->rateDate,
            'averageRate' => $this->averageRate,
            'buyRate' => $this->buyRate,
            'sellRate' => $this->sellRate,
        ];
    }
}


