<?php

namespace App\Http\Controllers;

use App\Http\Requests\Products\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Helpers\ApiResponse;
use App\Http\Requests\Products\OnlyId\ProductIdRequest;
use App\Services\ProductService;

class ProductController extends Controller
{
    private ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function list()
    {
        $products = $this->productService->list();
        return ApiResponse::success($products, 'Products retrieved successfully');
    }

    public function create(StoreProductRequest $request)
    {
        $product = $this->productService->create($request->validated());
        return ApiResponse::success($product, 'Product created successfully', 201);
    }

    public function getById(ProductIdRequest $request)
    {
        $product = $this->productService->getById($request->validated());
        return ApiResponse::success($product, 'Product retrieved successfully');
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());
        return ApiResponse::success($product, 'Product updated successfully');
    }
    public function destroy(ProductIdRequest $request)
    {
        $this->productService->delete($request->validated());
        return ApiResponse::success(null, 'Product deleted successfully', 204);
    }
}
