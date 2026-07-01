<?php

namespace App\Models;

use App\Converter\Category\PrimitiveToCategoryConverter;
use App\Dto\Request\Category\CategoryFilterRequest;
use App\Entity\Category\Category;
use Config\Database;
use CodeIgniter\Database\BaseConnection;

final class CategoryModel {
    private BaseConnection $database;
    private PrimitiveToCategoryConverter $converter;

    public function __construct(){ 
        $this->database = Database::connect();
        $this->converter = new PrimitiveToCategoryConverter();
    }

    public function insert(Category $category): Category
    {
        $query = "INSERT INTO categories (name) VALUES (?)";

        $this->database->query($query, [
            $category->getName()
        ]);

        $id = $this->database->insertID();

        return new Category(
            $id,
            $category->getName()
        );
        
    }

    public function find(int $id): ?Category
    {
        $query = "SELECT id, name FROM categories  WHERE id = ? ";
        $result = $this->database->query($query, [$id]);

        $primitive = $result->getRow();

        if(is_null($primitive)) {
            return null;
        }

        $category = $this->converter->convert($primitive);

        return $category;
    }
    /**
     * @return Category[]
     */

    public function search(CategoryFilterRequest $request): array 
    {
        $parameters = [];

        $selectQuery = "SELECT C.id, C.name ";
        $fromQuery = "FROM categories C ";
        $whereQuery = "WHERE 1 = 1 ";
        if ($request->getName()){
            $whereQuery.= " AND C.name LIKE ? ";
            $name = $request->getName();
            $parameters[]= "%name%";
        }

        $orderQuery = "ORDER BY C.id ASC ";

        $paginationQuery ="LIMIT ?, ? ";
        $parameters[] = $request->getPagination()->getLimit();
        $parameters[] = $request->getPagination()->getOffset();

        $fullQuery = $selectQuery.$fromQuery.$whereQuery.$orderQuery.$paginationQuery;

        $result = $this->database->query($fullQuery, $parameters);
        $primitives = $result->getResult();

        $entities = [];
        foreach ($primitives as $primitive) {
            $entities[] = $this->converter->convert($primitive);
        }
        return $entities;
    }

    public function update(Category $category): Category
    {
        $query = "UPDATE categories SET name = ? WHERE id = ?";
        $this->database->query($query, [
            $category->getName(),
            $category->getId()
        ]);

        return $category;
    }

    public function delete(int $id): void{
        $query = "DELETE FROM categories WHERE id = ?";
        $this->database->query($query, [$id]);
    } 

}