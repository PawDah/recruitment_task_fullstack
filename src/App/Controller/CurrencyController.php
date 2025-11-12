<?php

declare(strict_types=1);

namespace App\Controller;

use App\Currency\CurrencyRateService;
use DateTimeImmutable;
use DateTimeInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

final class CurrencyController extends AbstractController
{
    private CurrencyRateService $currencyRateService;

    public function __construct(CurrencyRateService $currencyRateService)
    {
        $this->currencyRateService = $currencyRateService;
    }

    public function list(Request $request): JsonResponse
    {
        $date = $this->resolveDateFromRequest($request);

        $rates = $this->currencyRateService->getRates($date);

        return $this->json([
            'requestedDate' => $date->format('d-m-Y'),
            'rates' => array_map(static fn($rate) => $rate->toArray(), $rates),
        ]);
    }

    public function history(string $code, Request $request): JsonResponse
    {
        $date = $this->resolveDateFromRequest($request);

        $history = $this->currencyRateService->getHistory($code, $date);

        return $this->json([
            'requestedDate' => $date->format('d-m-Y'),
            'currencyCode' => strtoupper($code),
            'history' => array_map(static fn($point) => $point->toArray(), $history),
        ]);
    }

    private function resolveDateFromRequest(Request $request): DateTimeInterface
    {
        $date = $request->query->get('date');

        if ($date === null) {
            return new DateTimeImmutable('today');
        }

        $dateTime = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        if ($dateTime === false) {
            throw new BadRequestHttpException('Invalid date format. Expected Y-m-d.');
        }

        if ($dateTime > new DateTimeImmutable('today')) {
            throw new BadRequestHttpException('Date cannot be in the future.');
        }

        return $dateTime;
    }
}


