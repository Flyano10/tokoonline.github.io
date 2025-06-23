<?php

namespace Modules\Shop\Repositories\Front;

use Modules\Shop\Entities\Category;
use Modules\Shop\Entities\Product;
use Modules\Shop\Entities\Tag;
use Modules\Shop\Repositories\Front\Interfaces\ProductRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class ProductRepository implements ProductRepositoryInterface {

    public function findAll($options = [])
    {
        $perPage = $options['per_page'] ?? null;
        $categorySlug = $options['filter']['category'] ?? null;
        $tagSlug = $options['filter']['tag'] ?? null;
        $priceFilter = $options['filter']['price'] ?? null;
        $sort = $options['sort'] ?? null;

        $products = Product::with(['categories', 'tags']);

        // Filter berdasarkan status login user
        if (!Auth::check()) {
            // Jika belum login, hanya tampilkan product yang public
            $products = $products->where('is_public', true);
        }
        // Jika sudah login, tampilkan semua product

        if ($categorySlug) {
            $category = Category::where('slug', $categorySlug)->firstOrFail();

            $childCategoryIDs = Category::childIDs($category->id);

            $categoryIDs = array_merge([$category->id], $childCategoryIDs);

            $products = $products->whereHas('categories', function ($query) use ($categoryIDs) {
                $query->whereIn('shop_categories.id', $categoryIDs);
            });
        }

        if ($tagSlug) {
            $tag = Tag::where('slug', $tagSlug)->firstOrFail();

            $products = $products->whereHas('tags', function ($query) use ($tag) {
                $query->where('shop_tags.id', $tag->id);
            });
        }

        if ($priceFilter) {
            $products = $products->where('price', '>=', $priceFilter['min'])
                ->where('price', '<=', $priceFilter['max']);
        }

        if ($sort) {
            $products = $products->orderBy($sort['sort'], $sort['order']);
        }

        if ($perPage) {
            return $products->paginate($perPage);
        }

        return $products->get();
    }

    public function findBySKU($sku)
    {
        $product = Product::where('sku', $sku);
        
        // Filter berdasarkan status login user
        if (!Auth::check()) {
            $product = $product->where('is_public', true);
        }
        
        return $product->firstOrFail();
    }

    public function findByID($id)
    {
        $product = Product::where('id', $id);
        
        // Filter berdasarkan status login user
        if (!Auth::check()) {
            $product = $product->where('is_public', true);
        }
        
        return $product->firstOrFail();
    }
}