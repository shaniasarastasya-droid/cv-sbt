<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Catalog extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $category = $this->request->getGet('category');
        $search = $this->request->getGet('search');

        if ($search) {
            $products = $productModel->search($search);
        } elseif ($category) {
            $products = $productModel->findByCategory($category);
        } else {
            $products = $productModel->findActive();
        }

        $categories = $productModel->select('category')
            ->distinct()
            ->where('is_active', true)
            ->where('category !=', null)
            ->findAll();

        return view('catalog/index', [
            'title'      => 'Katalog Produk',
            'pageTitle'  => 'Katalog Produk',
            'activeMenu' => 'catalog',
            'products'   => $products,
            'categories' => array_column($categories, 'category'),
            'selectedCategory' => $category,
            'search'     => $search,
        ]);
    }

    public function detail(int $id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if (!$product || !$product->is_active) {
            return redirect()->to('/products')->with('error', 'Produk tidak ditemukan.');
        }

        return view('catalog/detail', [
            'title'      => $product->product_name,
            'pageTitle'  => 'Detail Produk',
            'activeMenu' => 'catalog',
            'product'    => $product,
        ]);
    }
}
