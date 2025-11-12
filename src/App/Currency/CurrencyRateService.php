<?php

declare(strict_types=1);

namespace App\Currency;

use App\Currency\Dto\CurrencyRate;
use App\Currency\Dto\CurrencyRateHistoryPoint;
use DateTimeImmutable;
use DateTimeInterface;
use Psr\Cache\InvalidArgumentException;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

final class CurrencyRateService
{
    private const HISTORY_DAYS = 14;

    private CurrencyConfigProvider $configProvider;
    private NbpRateClient $nbpRateClient;
    private CacheInterface $cache;

    public function __construct(
        CurrencyConfigProvider $configProvider,
        NbpRateClient $nbpRateClient,
        CacheInterface $cache
    ) {
        $this->configProvider = $configProvider;
        $this->nbpRateClient = $nbpRateClient;
        $this->cache = $cache;
    }

    /**
     * @return CurrencyRate[]
     * @throws InvalidArgumentException
     */
    public function getRates(DateTimeInterface $selectedDate): array
    {
        $date = DateTimeImmutable::createFromInterface($selectedDate);

        $rates = [];
        foreach ($this->configProvider->all() as $config) {
            $rates[] = $this->cache->get(
                $this->cacheKey('rate', $config->getCode(), $date),
                function (ItemInterface $item) use ($config, $date): CurrencyRate {
                    $item->expiresAfter(1800);

                    $nbpRate = $this->nbpRateClient->fetchClosestAverageRate($config->getCode(), $date);

                    $avg = (float) $nbpRate['mid'];
                    $buy = $config->supportsBuying() ? $avg - $config->getBuyDifference() : null;
                    $sell = $avg + $config->getSellDifference();

                    return new CurrencyRate(
                        $config->getCode(),
                        $config->getName(),
                        $this->formatDate($nbpRate['effectiveDate']),
                        $this->formatMoney($avg),
                        $buy !== null ? $this->formatMoney($buy) : null,
                        $this->formatMoney($sell)
                    );
                }
            );
        }

        return $rates;
    }

    /**
     * @return CurrencyRateHistoryPoint[]
     * @throws InvalidArgumentException
     */
    public function getHistory(string $currencyCode, DateTimeInterface $selectedDate): array
    {
        $config = $this->configProvider->get($currencyCode);
        $date = DateTimeImmutable::createFromInterface($selectedDate);

        /** @var CurrencyRateHistoryPoint[] $history */
        $history = $this->cache->get(
            $this->cacheKey('history', $config->getCode(), $date),
            function (ItemInterface $item) use ($config, $date): array {
                $item->expiresAfter(1800);

                $raw = $this->nbpRateClient->fetchHistoricalRates(
                    $config->getCode(),
                    $date,
                    self::HISTORY_DAYS
                );

                $points = [];

                foreach ($raw as $entry) {
                    $avg = (float) $entry['mid'];
                    $buy = $config->supportsBuying() ? $avg - $config->getBuyDifference() : null;
                    $sell = $avg + $config->getSellDifference();

                    $points[] = new CurrencyRateHistoryPoint(
                        $this->formatDate($entry['effectiveDate']),
                        $this->formatMoney($avg),
                        $buy !== null ? $this->formatMoney($buy) : null,
                        $this->formatMoney($sell)
                    );
                }

                return $points;
            }
        );

        return $history;
    }

    private function cacheKey(string $type, string $code, DateTimeInterface $date): string
    {
        return sprintf('currency_%s_%s_%s', $type, strtoupper($code), $date->format('Y-m-d'));
    }

    private function formatMoney(float $value): float
    {
        return round($value, 4);
    }

    private function formatDate(string $date): string
    {
        $dateTime = DateTimeImmutable::createFromFormat('Y-m-d', $date);

        if ($dateTime === false) {
            return $date;
        }

        return $dateTime->format('d-m-Y');
    }
}

