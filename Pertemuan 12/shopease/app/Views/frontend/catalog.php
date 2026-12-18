<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="mb-4">
    <div class="mb-4">
        <h1 class="section-title">Product Catalog</h1>
        <p class="text-secondary">Find products that match your needs.</p>
    </div>

    <form action="<?= base_url('/catalog') ?>" method="get" class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="keyword" class="form-label fw-semibold">Search Product</label>
                    <input
                        type="text"
                        id="keyword"
                        name="q"
                        class="form-control"
                        placeholder="Enter product name..."
                        value="<?= esc($keyword) ?>"
                    >
                </div>

                <div class="col-md-3">
                    <label for="category" class="form-label fw-semibold">Category</label>
                    <select name="category" id="category" class="form-select">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option
                                value="<?= esc($category['id']) ?>"
                                <?= (string) $selectedCategory === (string) $category['id'] ? 'selected' : '' ?>
                            >
                                <?= esc($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="sort" class="form-label fw-semibold">Sort By</label>
                    <select name="sort" id="sort" class="form-select">
                        <option value="newest" <?= $selectedSort === 'newest' ? 'selected' : '' ?>>Newest</option>
                        <option value="price_low" <?= $selectedSort === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_high" <?= $selectedSort === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                        <option value="name" <?= $selectedSort === 'name' ? 'selected' : '' ?>>Name: A-Z</option>
                    </select>
                </div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </div>
        </div>
    </form>
</section>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Available Products</h5>
        <span class="text-secondary small">
            <?= count($products) ?> products on this page
        </span>
    </div>

    <div class="row g-4">
        <?php foreach ($products as $product): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card shadow-sm h-100">
                    <?php if (!empty($product['image'])): ?>
                        <img
                            src="<?= base_url('uploads/products/' . $product['image']) ?>"
                            class="card-img-top product-image"
                            alt="<?= esc($product['name']) ?>"
                        >
                    <?php else: ?>
                        <div class="product-image d-flex align-items-center justify-content-center">
                            <i class="bi bi-image display-3 text-secondary"></i>
                        </div>
                    <?php endif; ?>

                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-light text-primary align-self-start mb-2">
                            <?= esc($product['category_name']) ?>
                        </span>

                        <h6 class="fw-bold"><?= esc($product['name']) ?></h6>

                        <p class="text-primary fw-bold mb-2">
                            Rp <?= number_format((float) $product['price'], 0, ',', '.') ?>
                        </p>

                        <p class="text-secondary small mb-3">
                            Stock: <?= esc($product['stock']) ?>
                        </p>

                        <a
                            href="<?= base_url('/product/' . $product['slug']) ?>"
                            class="btn btn-outline-primary w-100 mt-auto"
                        >
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($products)): ?>
            <div class="col-12">
                <div class="text-center py-5 card border-0 shadow-sm">
                    <i class="bi bi-search display-3 text-secondary"></i>
                    <h5 class="mt-3">No Products Found</h5>
                    <p class="text-secondary mb-3">
                        Try another keyword or category.
                    </p>
                    <div>
                        <a href="<?= base_url('/catalog') ?>" class="btn btn-primary">
                            Reset Filters
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-4">
        <?= $pager->links('default', 'default_full') ?>
    </div>
</section>

<?= $this->endSection() ?>
