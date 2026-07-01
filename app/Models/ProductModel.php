<?php

namespace App\Models;

use App\Converter\Product\PrimitiveToProductConverter;
use App\Converter\Product\Projection\PrimitiveToProductProjectionConverter;
use App\Dto\Request\Product\ProductFilterRequest;
use App\Entity\Product\Product;
use App\Entity\Product\Projection\ProductProjection;
use Config\Database;
use CodeIgniter\Database\BaseConnection;

final class ProductModel {
    private BaseConnection $database;
    private PrimitiveToProductConverter $converter;
    private PrimitiveToProductProjectionConverter $projectionConverter;

    public function __construct() {
        $this->database = Database::connect();
        $this->converter = new PrimitiveToProductConverter();
        $this->projectionConverter = new PrimitiveToProductProjectionConverter();
    }

    



    public function insert (Product $product): Product
    {
        $query = "INSERT INTO products (name, description, price, stock, image_url, category_id, active) VALUES (?, ?, ?, ?, ?, ?, ?)";

        $this->database->query($query,
            [
                $product->getName(),
                $product->getDescription(),
                $product->getPrice(),
                $product->getStock(),
                $product->getImageUrl(),
                $product->getCategoryId(),
                1
            ]
        );
        $id = $this->database->insertID();

        return new Product(
            $id,
            $product->getName(),
            $product->getDescription(),
            $product->getPrice(),
            $product->getStock(),
            $product->getImageUrl(),
            $product->getCategoryId()
            
        );
        
    }

    public function find(int $id): ?Product
    {
        $query = "SELECT P.id, P.name, P.description, P.price, P.stock, P.image_url, P.category_id, P.active FROM products P WHERE P.id = ?";
        $result = $this->database->query($query, [$id]);

        $primitive = $result->getRow();

        if (is_null($primitive)) {
            return null;
        }

        $product = $this->converter->convert($primitive);
        return $product;
    }

    public function findProjection(int $id): ?ProductProjection
    {
        $query =  "SELECT P.id, P.name, P.description, P.price, P.stock, P.image_url, P.category_id, C.name as categoryName ";
        $query.=  "FROM products P ";
        $query.= "INNER JOIN categories C ON (P.category_id = C.id) ";
        $query.= "WHERE P.id = ? ";
        $result = $this->database->query($query, [$id]);

        $primitive = $result->getRow();

        if (empty($primitive)) {
            return null;
        }

        $product = $this->projectionConverter->convert($primitive);

        return $product;
    }

   /**
    * @return Product[]
    */
    public function search(ProductFilterRequest $request): array
    {
        $parameters = [];
        $selectQuery = "SELECT P.id, P.name, P.description, P.price, P.stock, P.image_url, P.category_id, P.active ";
        $fromQuery = "FROM products P ";
        $whereQuery = $request->getIncludeInactive() ? " WHERE 1 = 1 " : " WHERE P.active = 1 ";
        if ($request->getName()){
            $whereQuery.= " AND P.name LIKE ? ";
            $name = $request->getName();
            $parameters[] = "%$name%";
        }

        $orderQuery = "ORDER BY P.id ASC ";

        $paginationQuery = "";
        if ($request->getPagination()->getLimit() > 0) {
            $paginationQuery = "LIMIT ?, ? ";
            $parameters[] = $request->getPagination()->getLimit();
            $parameters[] = $request->getPagination()->getOffset();
        }

        $fullQuery = $selectQuery.$fromQuery.$whereQuery.$orderQuery.$paginationQuery;

        $result = $this->database->query($fullQuery, $parameters);
        $primitives = $result->getResult();

        $entities = [];
        foreach ($primitives as $primitive) {
            $entities[] = $this->converter->convert($primitive);
        }

        return $entities;
    }

    public function update(Product $product): Product
    {
        $query = "UPDATE products SET name = ?, description = ?, price = ?, stock = ?, image_url = ?, category_id = ? WHERE id = ?";
        
        $this->database->query($query, [
            $product->getName(),
            $product->getDescription(),
            $product->getPrice(),
            $product->getStock(),
            $product->getImageUrl(),
            $product->getCategoryId(),
            $product->getId()
        ]);

        return $product;
    }

    /**
     * @return ProductProjection[]
     */
/**
     * @return ProductProjection[]
     */
    public function searchProjections(ProductFilterRequest $request): array {
        $parameters = [];
        $selectQuery = "SELECT P.id, P.name, P.description, P.price, P.stock, P.image_url, P.category_id, P.active, C.name AS categoryName ";
        $fromQuery = "FROM products P ";
        $fromQuery .= "INNER JOIN categories C ON (P.category_id = C.id) ";
        $whereQuery = $request->getIncludeInactive() ? " WHERE 1 = 1 " : " WHERE P.active = 1 ";

        if ($request->getName()) {
            $whereQuery .= " AND P.name LIKE ? ";
            $name = $request->getName();
            $parameters[] = "%$name%";
        }

        if (method_exists($request, 'getCategoryId') && $request->getCategoryId()) {
            $whereQuery .= " AND P.category_id = ? ";
            $parameters[] = $request->getCategoryId();
        }

        $orderQuery = "ORDER BY P.id ASC ";

        // 🚀 REPLICAMOS EL MISMO CAMBIO: Paginación dinámica por demanda
        $paginationQuery = "";
        if ($request->getPagination()->getLimit() > 0) {
            $paginationQuery = "LIMIT ?, ? ";
            $parameters[] = $request->getPagination()->getLimit();
            $parameters[] = $request->getPagination()->getOffset();
        }

        $fullQuery = $selectQuery . $fromQuery . $whereQuery . $orderQuery . $paginationQuery;

        $result = $this->database->query($fullQuery, $parameters);
        $primitives = $result->getResult();

        $entities = [];
        foreach ($primitives as $primitive) {
            $entities[] = $this->projectionConverter->convert($primitive);
        }

        return $entities;
    }
    public function delete(int $id): void
    {
    $product = $this->find($id);
    if (is_null($product)) {
        return;
    }

    $newStatus = $product->isActive() ? 0 : 1;

    $query = "UPDATE products SET active = ? WHERE id = ?";
    $this->database->query($query, [$newStatus, $id]);
    }

        public function decrementStock(int $productId, int $quantity): void
    {
        $query = "UPDATE products SET stock = stock - ? WHERE id = ?";
        $this->database->query($query, [$quantity, $productId]);
    }


}