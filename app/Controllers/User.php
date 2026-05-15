<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\UserModel;

class User extends BaseController
{
    public function index(): string
    {
        $model = new UserModel();

        return view('users/index', [
            'users' => $model->orderBy('user_id', 'DESC')->findAll(),
        ]);
    }

    public function create(): string
    {
        return view('users/form', [
            'title'  => 'Tambah User',
            'user'   => null,
            'errors' => session('errors') ?? [],
        ]);
    }

    public function store()
    {
        if (! $this->validate(['name' => 'required|min_length[3]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $model->insert($this->request->getPost(['name']));

        return redirect()->to('/users')->with('message', 'User berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $model = new UserModel();
        $user  = $model->find($id);

        if ($user === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('User tidak ditemukan.');
        }

        return view('users/form', [
            'title'  => 'Edit User',
            'user'   => $user,
            'errors' => session('errors') ?? [],
        ]);
    }

    public function update(int $id)
    {
        if (! $this->validate(['name' => 'required|min_length[3]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();

        if ($model->find($id) === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('User tidak ditemukan.');
        }

        $model->update($id, $this->request->getPost(['name']));

        return redirect()->to('/users')->with('message', 'User berhasil diperbarui.');
    }
    

    public function delete(int $id)
    {
        $transactionModel = new TransactionModel();
        $usageCount       = $transactionModel->where('user_id', $id)->countAllResults();

        if ($usageCount > 0) {
            return redirect()->to('/users')->with('error', 'User tidak bisa dihapus karena sudah dipakai di transaksi.');
        }

        $model = new UserModel();
        $model->delete($id);

        return redirect()->to('/users')->with('message', 'User berhasil dihapus.');
    }
}
