<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\TransactionModel;

class Product extends BaseController
{
    public function index(): string
    {
        $model = new ProductModel();

        return view('products/index', [
            'products' => $model->orderBy('product_id', 'DESC')->findAll(),
        ]);
    }

    public function create(): string
    {
        return view('products/form', [
            'title'   => 'Tambah Produk',
            'product' => null,
            'errors'  => session('errors') ?? [],
        ]);
    }

    public function store()
    {
        $rules = [
            'product_name' => 'required|min_length[3]',
            'qty_in_stock' => 'required|integer|greater_than_equal_to[0]',
            'price'        => 'required|integer|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new ProductModel();
        $model->insert($this->request->getPost(['product_name', 'qty_in_stock', 'price']));

        return redirect()->to('/products')->with('message', 'Produk berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $model   = new ProductModel();
        $product = $model->find($id);

        if ($product === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('products/form', [
            'title'   => 'Edit Produk',
            'product' => $product,
            'errors'  => session('errors') ?? [],
        ]);
    }

    public function update(int $id)
    {
        $rules = [
            'product_name' => 'required|min_length[3]',
            'qty_in_stock' => 'required|integer|greater_than_equal_to[0]',
            'price'        => 'required|integer|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new ProductModel();

        if ($model->find($id) === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        $model->update($id, $this->request->getPost(['product_name', 'qty_in_stock', 'price']));

        return redirect()->to('/products')->with('message', 'Produk berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $transactionModel = new TransactionModel();
        $usageCount       = $transactionModel->where('product_id', $id)->countAllResults();

        if ($usageCount > 0) {
            return redirect()->to('/products')->with('error', 'Produk tidak bisa dihapus karena sudah dipakai di transaksi.');
        }

        $model = new ProductModel();
        $model->delete($id);

        return redirect()->to('/products')->with('message', 'Produk berhasil dihapus.');
    }
}
