<?php

/** @var array $products */ ?>
<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/navbar') ?>

<div class="container mt-5">

    <?php if (session()->getFlashdata('message')): ?>

        <div class="alert alert-success">
            <?= session()->getFlashdata('message') ?>
        </div>

    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>

        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>

    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2>Data Product</h2>

        <a href="<?= base_url('products/create') ?>"
            class="btn btn-primary">
            Tambah Product
        </a>

    </div>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Product</th>
                <th>Stock</th>
                <th>Harga</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($products as $p): ?>

                <tr>

                    <td><?= $p['product_id'] ?></td>

                    <td><?= $p['product_name'] ?></td>

                    <td><?= $p['qty_in_stock'] ?></td>

                    <td>
                        Rp <?= number_format($p['price']) ?>
                    </td>

                    <td>
                        <a href="<?= base_url('products/edit/' . $p['product_id']) ?>"
                            class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <a href="<?= base_url('products/delete/' . $p['product_id']) ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin hapus data?')">

                            Delete
                        </a>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?= $this->include('layouts/footer') ?>