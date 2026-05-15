<?php

/** @var array $users */ ?>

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

        <h2>Data User</h2>

        <a href="<?= base_url('users/create') ?>"
            class="btn btn-primary">
            Tambah Data
        </a>

    </div>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">

            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th width="180">Aksi</th>
            </tr>

        </thead>

        <tbody>

            <?php foreach ($users as $u): ?>

                <tr>

                    <td><?= $u['user_id'] ?></td>

                    <td><?= $u['name'] ?></td>

                    <td>

                        <a href="<?= base_url('users/edit/' . $u['user_id']) ?>"
                            class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <a href="<?= base_url('users/delete/' . $u['user_id']) ?>"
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