<?php

/** @var string $title */
/** @var array $errors */
/** @var array|null $product */

?>

<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/navbar') ?>

<div class="container mt-5">

    <h2><?= $title ?></h2>

    <?php if ($errors): ?>

        <div class="alert alert-danger">

            <ul class="mb-0">

                <?php foreach ($errors as $error): ?>

                    <li><?= $error ?></li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>

    <form action="<?= $product
                        ? base_url('products/update/' . $product['product_id'])
                        : base_url('products/store') ?>"
        method="post">

        <div class="mb-3">

            <label>Nama Product</label>

            <input
                type="text"
                name="product_name"
                class="form-control"
                value="<?= old('product_name', $product['product_name'] ?? '') ?>">

        </div>

        <div class="mb-3">

            <label>Stock</label>

            <input
                type="number"
                name="qty_in_stock"
                class="form-control"
                value="<?= old('qty_in_stock', $product['qty_in_stock'] ?? '') ?>">

        </div>

        <div class="mb-3">

            <label>Harga</label>

            <input
                type="number"
                name="price"
                class="form-control"
                value="<?= old('price', $product['price'] ?? '') ?>">

        </div>

        <button type="submit" class="btn btn-success">

            Simpan

        </button>

    </form>

</div>

<?= $this->include('layouts/footer') ?>