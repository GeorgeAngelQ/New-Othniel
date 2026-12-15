<?php

namespace App\Services;

use App\Models\Cart;
use App\Enums\CartStatus;
use App\Models\Product;
use App\Repository\ProductRepository;
use Illuminate\Support\Collection;

class ProductService
{
    private ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function list(): Collection
    {
        return $this->productRepository->getAll();
    }

    public function getById(int $id): ?Product
    {
        return $this->productRepository->getById($id);
    }
    
    public function getByCategory(int $category_id): Collection
    {
        return $this->productRepository->getByCategoryId($category_id);
    }

    public function create(array $data): Product
    {
        return $this->productRepository->create($data);
    }

    public function update(int $id_product, array $data): Product
    {
        return $this->productRepository->update($id_product, $data);
    }

    public function delete(int $id_product): void
    {
        $this->productRepository->delete($id_product);
    }
}
