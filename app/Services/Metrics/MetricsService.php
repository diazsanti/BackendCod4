<?php

namespace App\Services\Metrics;

use App\Models\MetricsModel;
use App\Dto\Response\Metrics\DashboardMetricsResponse;

final class MetricsService 
{
    private MetricsModel $metricsModel;

    public function __construct() 
    {
        $this->metricsModel = new MetricsModel();
    }

    public function getDashboardMetrics(): DashboardMetricsResponse 
    {
        $totalIngresos = $this->metricsModel->getTotalIngresos();
        $totalPedidos = $this->metricsModel->getTotalPedidos();
        $totalProductos = $this->metricsModel->getTotalProductos();
        
        $dailyData = $this->metricsModel->getVentasDiarias();
        $categoryData = $this->metricsModel->getVentasPorCategoria();
        
        $topProductsData = $this->metricsModel->getTopProductos();

        if (empty($dailyData)) {
            $dailyData = [['name' => 'Sin ventas', 'ventas' => 0]];
        }
        
        if (empty($categoryData)) {
            $categoryData = [['name' => 'Sin categorías', 'value' => 0]];
        }

        if (empty($topProductsData)) {
            $topProductsData = [['name' => 'Sin productos', 'cantidad' => 0]];
        }

        $ticketPromedio = $totalPedidos > 0 ? ($totalIngresos / $totalPedidos) : 0;

        $cards = [
            'totalIngresos' => $totalIngresos,
            'totalPedidos' => $totalPedidos,
            'totalProductos' => $totalProductos,
            'ticketPromedio' => $ticketPromedio 
        ];

        return new DashboardMetricsResponse($cards, [
            'dailySales' => $dailyData,
            'categoryDistribution' => $categoryData,
            'topProducts' => $topProductsData 
        ]);
    }
}