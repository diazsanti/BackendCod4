<?php

namespace App\Models;

use Config\Database;
use CodeIgniter\Database\BaseConnection;

final class MetricsModel 
{
    private BaseConnection $database;

    public function __construct() 
    {
        $this->database = Database::connect();
    }

    public function getTotalIngresos(): float 
    {
        $query = $this->database->query("SELECT SUM(total_amount) as total FROM orders");
        return (float) ($query->getRow()->total ?? 0);
    }

    public function getTotalPedidos(): int 
    {
        $query = $this->database->query("SELECT COUNT(id) as total FROM orders");
        return (int) ($query->getRow()->total ?? 0);
    }

    public function getTotalProductos(): int 
    {
        $query = $this->database->query("SELECT COUNT(id) as total FROM products WHERE active = 1");
        return (int) ($query->getRow()->total ?? 0);
    }

    public function getVentasDiarias(): array 
    {
        $sql = "SELECT 
                    DATE_FORMAT(created_at, '%d/%m') as name, 
                    SUM(total_amount) as ventas 
                FROM orders 
                WHERE created_at >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
                GROUP BY DATE(created_at), DATE_FORMAT(created_at, '%d/%m')
                ORDER BY DATE(created_at) ASC";
        
        return $this->database->query($sql)->getResultArray();
    }


public function getVentasPorCategoria(): array 
{
    $sql = "SELECT 
                c.name as name, 
                SUM(od.price * od.quantity) as value 
            FROM orders o
            JOIN order_details od ON o.id = od.order_id   
            JOIN products p ON od.product_id = p.id     
            JOIN categories c ON p.category_id = c.id   
            GROUP BY c.id, c.name
            ORDER BY value DESC";
    
    return $this->database->query($sql)->getResultArray();
}


    public function getTopProductos(): array 
    {
        $sql = "SELECT 
                    p.name as name, 
                    SUM(od.quantity) as cantidad
                FROM order_details od
                JOIN products p ON od.product_id = p.id
                GROUP BY p.id, p.name
                ORDER BY cantidad DESC
                LIMIT 5";
        
        return $this->database->query($sql)->getResultArray();
    }
}