<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="px-margin-desktop py-stack-md max-w-container-max-width mx-auto">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-body-sm text-on-surface-variant mb-stack-md">
        <a href="/admin" class="hover:text-primary transition-colors">Home</a>
        <?= svg_icon('chevron_right', "icon text-[16px]") ?>
        <a href="/admin" class="hover:text-primary transition-colors">Admin</a>
        <?= svg_icon('chevron_right', "icon text-[16px]") ?>
        <a href="/admin/products" class="hover:text-primary transition-colors">Produk</a>
        <?= svg_icon('chevron_right', "icon text-[16px]") ?>
        <span class="text-primary font-semibold"><?= $product ? 'Edit' : 'Tambah' ?></span>
    </nav>

    <!-- Page Title -->
    <div class="mb-stack-md">
        <h1 class="text-headline-md font-headline-md text-primary font-bold"><?= $product ? 'Edit Produk' : 'Tambah Produk Baru' ?></h1>
    </div>

    <!-- Form Card -->
    <div class="bg-surface-container-lowest border border-outline-variant rounded-lg p-stack-md">
        <form action="<?= $product ? '/admin/products/update/' . $product->id : '/admin/products/store' ?>" method="post">
            <?= csrf_field() ?>

            <!-- Row 1: Kode & Nama Produk -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter mb-stack-md">
                <div>
                    <label for="product_code" class="block font-label-md text-label-md text-on-surface-variant mb-1">Kode Produk</label>
                    <input type="text" id="product_code" name="product_code"
                        class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                        placeholder="Contoh: WM-001"
                        value="<?= old('product_code', $product->product_code ?? '') ?>" required>
                </div>
                <div>
                    <label for="product_name" class="block font-label-md text-label-md text-on-surface-variant mb-1">Nama Produk</label>
                    <input type="text" id="product_name" name="product_name"
                        class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                        placeholder="Contoh: Wire Mesh 1/2 inch"
                        value="<?= old('product_name', $product->product_name ?? '') ?>" required>
                </div>
            </div>

            <!-- Row 2: Deskripsi -->
            <div class="mb-stack-md">
                <label for="description" class="block font-label-md text-label-md text-on-surface-variant mb-1">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all resize-y"
                    placeholder="Deskripsi produk..."><?= old('description', $product->description ?? '') ?></textarea>
            </div>

            <!-- Row 3: Kategori, Harga, Stok, Min. Pesan -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-gutter mb-stack-md">
                <div>
                    <label for="category" class="block font-label-md text-label-md text-on-surface-variant mb-1">Kategori</label>
                    <input type="text" id="category" name="category"
                        class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                        placeholder="Contoh: Wire Mesh"
                        value="<?= old('category', $product->category ?? '') ?>">
                </div>
                <div>
                    <label for="unit_price" class="block font-label-md text-label-md text-on-surface-variant mb-1">Harga Satuan (Rp)</label>
                    <input type="number" id="unit_price" name="unit_price"
                        class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                        placeholder="0"
                        value="<?= old('unit_price', $product->unit_price ?? 0) ?>" required>
                </div>
                <div>
                    <label for="stock_quantity" class="block font-label-md text-label-md text-on-surface-variant mb-1">Stok</label>
                    <input type="number" id="stock_quantity" name="stock_quantity"
                        class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                        placeholder="0"
                        value="<?= old('stock_quantity', $product->stock_quantity ?? 0) ?>">
                </div>
                <div>
                    <label for="min_order_quantity" class="block font-label-md text-label-md text-on-surface-variant mb-1">Min. Pesan</label>
                    <input type="number" id="min_order_quantity" name="min_order_quantity"
                        class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                        placeholder="1"
                        value="<?= old('min_order_quantity', $product->min_order_quantity ?? 1) ?>">
                </div>
            </div>

            <!-- Row 4: URL Gambar -->
            <div class="mb-stack-md">
                <label for="image_url" class="block font-label-md text-label-md text-on-surface-variant mb-1">URL Gambar</label>
                <input type="text" id="image_url" name="image_url"
                    class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                    placeholder="https://example.com/image.jpg"
                    value="<?= old('image_url', $product->image_url ?? '') ?>">
            </div>

            <!-- Row 5: Status Aktif -->
            <div class="mb-stack-md">
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input type="checkbox" name="is_active" value="1"
                        class="w-5 h-5 rounded border-outline-variant text-primary focus:ring-primary cursor-pointer accent-primary"
                        <?= (old('is_active', $product->is_active ?? true)) ? 'checked' : '' ?>>
                    <span class="font-body-sm text-on-surface group-hover:text-primary transition-colors">Aktif</span>
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-stack-md pt-stack-md border-t border-outline-variant">
                <button type="submit"
                    class="bg-primary-container text-on-primary-container px-6 py-2.5 rounded-lg font-label-md hover:opacity-90 active:scale-95 transition-all flex items-center gap-2">
                    <?= svg_icon('save', "icon text-[18px]") ?>
                    Simpan
                </button>
                <a href="/admin/products"
                    class="px-6 py-2.5 border border-outline-variant text-on-surface-variant rounded-lg font-label-md hover:bg-surface-container-high active:scale-95 transition-all flex items-center gap-2">
                    <?= svg_icon('arrow_back', "icon text-[18px]") ?>
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
