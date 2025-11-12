<?php

declare(strict_types=1);

namespace App\Currency;

final class CurrencyConfigProvider
{
    /**
     * @var CurrencyConfig[]
     */
    private array $currencies;

    /**
     * @param array<array<string, mixed>> $configuration
     */
    public function __construct(array $configuration)
    {
        $this->currencies = array_map(static function (array $item): CurrencyConfig {
            return new CurrencyConfig(
                $item['code'],
                $item['name'],
                (bool) $item['supports_buying'],
                (float) $item['buy_difference'],
                (float) $item['sell_difference']
            );
        }, $configuration);
    }

    /**
     * @return CurrencyConfig[]
     */
    public function all(): array
    {
        return $this->currencies;
    }

    public function get(string $code): CurrencyConfig
    {
        $normalizedCode = strtoupper($code);

        foreach ($this->currencies as $currency) {
            if ($currency->getCode() === $normalizedCode) {
                return $currency;
            }
        }

        throw new \InvalidArgumentException(sprintf('Unsupported currency code "%s".', $code));
    }
}


