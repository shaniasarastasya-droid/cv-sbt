<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Home extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            $userType = session()->get('user_type');

            if ($userType === 'admin') {
                return redirect()->to('/admin');
            }

            return redirect()->to('/dashboard');
        }

        $productModel = new ProductModel();
        $products = $productModel->where('is_active', true)->limit(8)->findAll();
        $categories = $productModel->select('category')
            ->distinct()
            ->where('is_active', true)
            ->where('category !=', null)
            ->findAll();

        $filePath = FCPATH . 'assets/qwerty1.html';
        if (!file_exists($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $html = file_get_contents($filePath);

        $catalogHtml = $this->renderCatalog($products, array_column($categories, 'category'));
        $html = str_replace('<!--PRODUCT_CATALOG_PLACEHOLDER-->', $catalogHtml, $html);

        return $this->response->setBody($html);
    }

    public function about()
    {
        $filePath = FCPATH . 'assets/qwerty-tentang.html';
        if (!file_exists($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return $this->response->setBody(file_get_contents($filePath));
    }

    private function renderCatalog(array $products, array $categories): string
    {
        $filterButtons = '<button class="whitespace-nowrap px-4 py-2 bg-primary text-on-primary rounded-full font-label-md transition-all catalog-filter active" data-category="all">Semua</button>';
        foreach ($categories as $cat) {
            $filterButtons .= '<button class="whitespace-nowrap px-4 py-2 border border-outline-variant hover:bg-surface-container-high rounded-full font-label-md transition-all catalog-filter" data-category="' . esc($cat) . '">' . esc($cat) . '</button>';
        }

        $productCards = '';
        foreach ($products as $p) {
            $stockClass = $p->stock_quantity > 10 ? 'text-status-completed' : 'text-status-pending';
            $stockIcon = $p->stock_quantity > 10 ? 'check_circle' : 'info';
            $img = $p->image_url ? esc($p->image_url) : 'https://via.placeholder.com/400x400?text=' . urlencode($p->product_name);

            $productCards .= '
            <div class="bg-white border border-outline-variant rounded-lg overflow-hidden group hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 flex flex-col h-full catalog-item" data-category="' . esc($p->category ?? '') . '">
                <div class="aspect-square relative overflow-hidden bg-surface-container">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" src="' . $img . '" alt="' . esc($p->product_name) . '">
                </div>
                <div class="p-4 flex flex-col flex-1">
                    <span class="font-label-sm text-secondary uppercase tracking-tighter mb-1">' . esc($p->category ?? '') . '</span>
                    <span class="font-label-sm text-on-surface-variant mb-1">SKU: ' . esc($p->product_code) . '</span>
                    <h3 class="font-headline-sm text-headline-sm mb-2 line-clamp-2">' . esc($p->product_name) . '</h3>
                    <div class="mt-auto">
                        <p class="font-body-md font-bold text-primary mb-3">Rp ' . number_format($p->unit_price, 0, ',', '.') . '</p>
                        <div class="flex items-center justify-between">
                            <span class="font-label-sm ' . $stockClass . ' flex items-center gap-1">
                                ' . svg_icon($stockIcon, 'icon text-[14px]') . '
                                Stok: ' . $p->stock_quantity . ' ' . ucfirst($p->category ?? 'unit') . '
                            </span>
                        </div>
                    </div>
                </div>
            </div>';
        }

        return '<div class="flex flex-col md:flex-row md:items-center justify-between mb-stack-md gap-stack-md">
            <h2 class="font-headline-lg text-headline-lg">Katalog Produk Ready Stock</h2>
            <div class="flex items-center gap-stack-sm overflow-x-auto pb-2 md:pb-0" id="catalogFilters">
                ' . $filterButtons . '
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter" id="catalogGrid">
            ' . $productCards . '
        </div>
        </div>';
    }
}
