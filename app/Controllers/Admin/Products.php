<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Products extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $products = $productModel->orderBy('created_at', 'DESC')->findAll();

        return view('admin/products/index', [
            'title'      => 'Stok Produk',
            'pageTitle'  => 'Stok Produk',
            'activeMenu' => 'products',
            'products'   => $products,
        ]);
    }

    public function create()
    {
        return view('admin/products/form', [
            'title'      => 'Tambah Produk',
            'pageTitle'  => 'Tambah Produk',
            'activeMenu' => 'products',
            'product'    => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'product_code' => 'required|max_length[50]|is_unique[products.product_code]',
            'product_name' => 'required|min_length[3]|max_length[100]',
            'unit_price'   => 'required|is_natural',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productModel = new ProductModel();
        $productModel->insert([
            'product_code'      => $this->request->getPost('product_code'),
            'product_name'      => $this->request->getPost('product_name'),
            'description'       => $this->request->getPost('description'),
            'category'          => $this->request->getPost('category'),
            'unit_price'        => $this->request->getPost('unit_price'),
            'stock_quantity'    => $this->request->getPost('stock_quantity') ?? 0,
            'min_order_quantity'=> $this->request->getPost('min_order_quantity') ?? 1,
            'image_url'         => $this->request->getPost('image_url'),
            'is_active'         => $this->request->getPost('is_active') ? true : false,
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if (!$product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        return view('admin/products/form', [
            'title'      => 'Edit Produk',
            'pageTitle'  => 'Edit Produk',
            'activeMenu' => 'products',
            'product'    => $product,
        ]);
    }

    public function update(int $id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if (!$product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $rules = [
            'product_code' => 'required|max_length[50]|is_unique[products.product_code,id,' . $id . ']',
            'product_name' => 'required|min_length[3]|max_length[100]',
            'unit_price'   => 'required|is_natural',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productModel->update($id, [
            'product_code'      => $this->request->getPost('product_code'),
            'product_name'      => $this->request->getPost('product_name'),
            'description'       => $this->request->getPost('description'),
            'category'          => $this->request->getPost('category'),
            'unit_price'        => $this->request->getPost('unit_price'),
            'stock_quantity'    => $this->request->getPost('stock_quantity') ?? 0,
            'min_order_quantity'=> $this->request->getPost('min_order_quantity') ?? 1,
            'image_url'         => $this->request->getPost('image_url'),
            'is_active'         => $this->request->getPost('is_active') ? true : false,
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if (!$product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $productModel->delete($id);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus.');
    }
}
