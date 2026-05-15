<?php

/** @var string $title */
/** @var array $errors */
/** @var array|null $transaction */
/** @var array $users */
/** @var array $products */
/** @var array $paymentMethods */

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

    <form action="<?= $transaction
                        ? base_url('transactions/update/' . $transaction['transaction_id'])
                        : base_url('transactions/store') ?>"
        method="post">

        <div class="mb-3">

            <label>User</label>

            <select name="user_id" class="form-select">

                <option value="">-- Pilih User --</option>

                <?php foreach ($users as $u): ?>

                    <option
                        value="<?= $u['user_id'] ?>"
                        <?= old('user_id', $transaction['user_id'] ?? '') == $u['user_id'] ? 'selected' : '' ?>>
                        <?= $u['name'] ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="mb-3">

            <label>Product</label>

            <select name="product_id" class="form-select">

                <option value="">-- Pilih Product --</option>

                <?php foreach ($products as $p): ?>

                    <option
                        value="<?= $p['product_id'] ?>"
                        <?= old('product_id', $transaction['product_id'] ?? '') == $p['product_id'] ? 'selected' : '' ?>>
                        <?= $p['product_name'] ?> (Stock: <?= $p['qty_in_stock'] ?>)
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="mb-3">

            <label>Payment Method</label>

            <select name="payment_method" class="form-select">

                <?php foreach ($paymentMethods as $pm): ?>

                    <option
                        value="<?= $pm ?>"
                        <?= old('payment_method', $transaction['payment_method'] ?? '') == $pm ? 'selected' : '' ?>>
                        <?= $pm ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="mb-3">

            <label>Qty</label>

            <input
                type="number"
                name="qty"
                class="form-control"
                value="<?= old('qty', $transaction['qty'] ?? '') ?>">

        </div>

        <button type="submit" class="btn btn-success">

            Simpan

        </button>

    </form>

</div>

<?= $this->include('layouts/footer') ?>