<?php

/** @var array $transactions */ ?>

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

        <h2>Data Transaksi</h2>

        <a href="<?= base_url('transactions/create') ?>"
            class="btn btn-primary">
            Tambah Data
        </a>

    </div>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">

            <tr>

                <th>ID</th>
                <th>User</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Payment</th>
                <th>Total</th>
                <th width="180">Aksi</th>

            </tr>

        </thead>

        <tbody>

            <?php foreach ($transactions as $t): ?>

                <tr>

                    <td><?= $t['transaction_id'] ?></td>

                    <td><?= $t['name'] ?></td>

                    <td><?= $t['product_name'] ?></td>

                    <td><?= $t['qty'] ?></td>

                    <td>Rp <?= number_format($t['price']) ?></td>

                    <td><?= $t['payment_method'] ?></td>

                    <td>
                        Rp <?= number_format($t['qty'] * $t['price']) ?>
                    </td>

                    <td>

                        <a href="<?= base_url('transactions/edit/' . $t['transaction_id']) ?>"
                            class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <a href="<?= base_url('transactions/delete/' . $t['transaction_id']) ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin hapus transaksi?')">

                            Delete

                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?= $this->include('layouts/footer') ?>