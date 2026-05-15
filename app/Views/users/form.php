<?php

/** @var string $title */
/** @var array $errors */
/** @var array|null $user */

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

    <form action="<?= $user
                        ? base_url('users/update/' . $user['user_id'])
                        : base_url('users/store') ?>"
        method="post">

        <div class="mb-3">

            <label>Nama User</label>

            <input
                type="text"
                name="name"
                class="form-control"
                value="<?= old('name', $user['name'] ?? '') ?>">

        </div>

        <button type="submit" class="btn btn-success">

            Simpan

        </button>

    </form>

</div>

<?= $this->include('layouts/footer') ?>