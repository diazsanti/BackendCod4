<?php

namespace App\Converter\Category;

use App\Entity\Category\Category;

final class PrimitiveToCategoryConverter {
    public function convert(object $primitive): Category
    {
        return new Category(
            $primitive->id,
            $primitive->name,
        );
    }
}