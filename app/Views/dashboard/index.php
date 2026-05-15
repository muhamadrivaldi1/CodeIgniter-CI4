<?php

/** @var array $summary */
/** @var array $recentTransactions */
?>

<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/navbar') ?>

<div class="container mt-5">

    <h1 class="mb-4">
        Dashboard CMS
    </h1>

    <div class="row">

        <div class="col-md-3 mb-3">

            <div class="card text-bg-primary">

                <div class="card-body">

                    <h5>Total User</h5>

                    <h2>
                        <?= $summary['userCount'] ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card text-bg-success">

                <div class="card-body">

                    <h5>Total Product</h5>

                    <h2>
                        <?= $summary['productCount'] ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card text-bg-warning">

                <div class="card-body">

                    <h5>Total Transaksi</h5>

                    <h2>
                        <?= $summary['transactionCount'] ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card text-bg-dark">

                <div class="card-body">

                    <h5>Total Revenue</h5>

                    <h4>
                        Rp <?= number_format($summary['totalRevenue']) ?>
                    </h4>

                </div>

            </div>

        </div>

    </div>

    <div class="card mt-4">

        <div class="card-header">

            <h5 class="mb-0">
                Recent Transactions
            </h5>

        </div>

        <div class="card-body">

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

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($recentTransactions as $t): ?>

                        <tr>

                            <td><?= $t['transaction_id'] ?></td>

                            <td><?= $t['name'] ?></td>

                            <td><?= $t['product_name'] ?></td>

                            <td><?= $t['qty'] ?></td>

                            <td>
                                Rp <?= number_format($t['price']) ?>
                            </td>

                            <td><?= $t['payment_method'] ?></td>

                            <td>
                                Rp <?= number_format($t['qty'] * $t['price']) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?= $this->include('layouts/footer') ?>