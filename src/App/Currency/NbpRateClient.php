<?php

declare(strict_types=1);

namespace App\Currency;

use DateInterval;
use DateTimeImmutable;
use DateTimeInterface;
use GuzzleHttp\ClientInterface;
use Psr\Log\LoggerInterface;
use RuntimeException;

final class NbpRateClient
{
    private const BASE_PATH = 'exchangerates/rates/a/';

    private ClientInterface $client;
    private ?LoggerInterface $logger;

    public function __construct(ClientInterface $client, ?LoggerInterface $logger = null)
    {
        $this->client = $client;
        $this->logger = $logger;
    }

    /**
     * Returns the most recent average NBP rate for the given code,
     * walking backwards from the provided date to account for non-trading days.
     *
     * @return array{effectiveDate: string, mid: float}
     */
    public function fetchClosestAverageRate(string $currencyCode, DateTimeInterface $date, int $maxLookbackDays = 10): array
    {
        $normalized = strtoupper($currencyCode);
        $current = DateTimeImmutable::createFromInterface($date);

        for ($attempt = 0; $attempt <= $maxLookbackDays; $attempt++) {
            $formattedDate = $current->format('Y-m-d');

            try {
                return $this->requestSingle($normalized, $formattedDate);
            } catch (RuntimeException $exception) {
                if ($attempt === $maxLookbackDays) {
                    throw $exception;
                }

                $current = $current->sub(new DateInterval('P1D'));
            }
        }

        throw new RuntimeException('Unable to fetch rate data.');
    }

    /**
     * @return array<int, array{effectiveDate:string, mid:float}>
     */
    public function fetchHistoricalRates(string $currencyCode, DateTimeInterface $date, int $requiredCount): array
    {
        $normalized = strtoupper($currencyCode);
        $endDate = DateTimeImmutable::createFromInterface($date);
        $lookbackDays = max($requiredCount + 10, 20); // ensure we cover non-trading days
        $startDate = $endDate->sub(new DateInterval(sprintf('P%dD', $lookbackDays)));

        $uri = sprintf(
            '%s%s/%s/%s/?format=json',
            self::BASE_PATH,
            $normalized,
            $startDate->format('Y-m-d'),
            $endDate->format('Y-m-d')
        );

        $payload = $this->request($uri);
        $rates = $payload['rates'] ?? [];

        if (count($rates) === 0) {
            throw new RuntimeException(sprintf('NBP did not return any historical data for %s.', $normalized));
        }

        $filtered = array_filter(
            $rates,
            static fn(array $item): bool => isset($item['mid'])
        );

        if (count($filtered) === 0) {
            throw new RuntimeException(sprintf('NBP historical data for %s is missing mid values.', $normalized));
        }

        return array_slice(array_values($filtered), -$requiredCount);
    }

    /**
     * @return array{effectiveDate: string, mid: float}
     */
    private function requestSingle(string $code, string $date): array
    {
        $uri = sprintf('%s%s/%s/?format=json', self::BASE_PATH, $code, $date);

        $payload = $this->request($uri);
        $rates = $payload['rates'] ?? [];

        if (count($rates) === 0 || !isset($rates[0]['mid'])) {
            throw new RuntimeException(sprintf('NBP did not return an average rate for %s on %s.', $code, $date));
        }

        return [
            'effectiveDate' => $rates[0]['effectiveDate'],
            'mid' => (float) $rates[0]['mid'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function request(string $uri): array
    {
        try {
            $response = $this->client->request('GET', $uri, [
                'headers' => [
                    'Accept' => 'application/json',
                ],
                'http_errors' => false,
            ]);
        } catch (\Throwable $exception) {
            $this->log('NBP API request failed: ' . $exception->getMessage(), ['uri' => $uri]);

            throw new RuntimeException('The currency provider is currently unavailable.', 0, $exception);
        }

        $statusCode = $response->getStatusCode();

        if ($statusCode === 404) {
            throw new RuntimeException('Rate data not available for requested date.');
        }

        if ($statusCode >= 400) {
            $this->log('NBP API responded with an error.', ['status' => $statusCode, 'uri' => $uri]);
            throw new RuntimeException('Unexpected response from the currency provider.');
        }

        $body = (string) $response->getBody();
        /** @var array<string, mixed>|null $payload */
        $payload = json_decode($body, true);

        if ($payload === null) {
            $this->log('Failed to decode NBP response body.', ['uri' => $uri, 'body' => $body]);
            throw new RuntimeException('Failed to decode response from the currency provider.');
        }

        return $payload;
    }

    /**
     * @param array<string, mixed> $context
     */
    private function log(string $message, array $context = []): void
    {
        if ($this->logger === null) {
            return;
        }

        $this->logger->error($message, $context);
    }
}


