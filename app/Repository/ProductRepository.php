<?php

namespace App\Repository;

use App\Models\Product;
use Illuminate\Support\Collection;

class ProductRepository
{

    public function getAll(): Collection
    {
        return Product::paginate(10);
    }

    public function getById(int $id): ?Product
    {
        return Product::find($id);
    }
    
    public function getByCategoryId(int $category_id): Collection
    {
        return Product::where('category_id', $category_id)->paginate(10);
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }
    public function update(int $id_product, array $data): Product
    {
        Product::where('id_product', $id_product)->update($data);
        return $this->getById($id_product);
    }

    public function delete(int $id_product): void
    {
        Product::where('id_product', $id_product)->delete();
    }
}
