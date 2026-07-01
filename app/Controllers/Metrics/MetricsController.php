<?php

namespace App\Controllers\Metrics;

use CodeIgniter\RESTful\ResourceController;
use App\Services\Metrics\MetricsService;

final class MetricsController extends ResourceController 
{
    private MetricsService $metricsService;

    public function __construct() 
    {
        $this->metricsService = new MetricsService();
    }

    public function index() 
    {
        try {
            $metricsDto = $this->metricsService->getDashboardMetrics();

            return $this->respond($metricsDto->toArray(), 200);
            
        } catch (\Exception $e) {
            return $this->respond([
                'error' => 'Ocurrió un error al procesar los indicadores.',
                'messages' => $e->getMessage()
            ], 500);
        }
    }
}