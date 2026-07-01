<?php

namespace App\Dto\Response\Metrics;

final class DashboardMetricsResponse 
{
    private array $cards;
    private array $chartData;

    public function __construct(array $cards, array $chartData) 
    {
        $this->cards = $cards;
        $this->chartData = $chartData;
    }

    public function toArray(): array 
    {
        return [
            'cards' => $this->cards,
            'chartData' => $this->chartData
        ];
    }
}