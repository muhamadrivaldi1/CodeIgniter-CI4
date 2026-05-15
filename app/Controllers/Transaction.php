<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\TransactionModel;
use App\Models\UserModel;

class Transaction extends BaseController
{
    private array $paymentMethods = [
        'Cash',
        'Transfer Bank',
        'E-Wallet',
    ];

    public function index(): string
    {
        $transactions = db_connect()->table('transactions t')
            ->select('t.transaction_id, t.payment_method, t.qty, u.name, p.product_name, p.price')
            ->join('users u', 'u.user_id = t.user_id')
            ->join('products p', 'p.product_id = t.product_id')
            ->orderBy('t.transaction_id', 'DESC')
            ->get()
            ->getResultArray();

        return view('transactions/index', [
            'transactions' => $transactions,
        ]);
    }

    public function create(): string
    {
        return view('transactions/form', [
            'title'          => 'Tambah Transaksi',
            'transaction'    => null,
            'users'          => (new UserModel())->orderBy('name', 'ASC')->findAll(),
            'products'       => (new ProductModel())->orderBy('product_name', 'ASC')->findAll(),
            'paymentMethods' => $this->paymentMethods,
            'errors'         => session('errors') ?? [],
        ]);
    }

    public function store()
    {
        $rules = [
            'user_id'        => 'required|integer',
            'product_id'     => 'required|integer',
            'payment_method' => 'required|in_list[Cash,Transfer Bank,E-Wallet]',
            'qty'            => 'required|integer|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productModel = new ProductModel();
        $product      = $productModel->find((int) $this->request->getPost('product_id'));
        $qty          = (int) $this->request->getPost('qty');

        if ($product === null) {
            return redirect()->back()->withInput()->with('error', 'Produk tidak ditemukan.');
        }

        if ($qty > (int) $product['qty_in_stock']) {
            return redirect()->back()->withInput()->with('error', 'Qty melebihi stok produk.');
        }

        $transactionModel = new TransactionModel();
        $transactionModel->insert($this->request->getPost(['user_id', 'product_id', 'payment_method', 'qty']));
        $productModel->update($product['product_id'], [
            'qty_in_stock' => (int) $product['qty_in_stock'] - $qty,
        ]);

        return redirect()->to('/transactions')->with('message', 'Transaksi berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $model       = new TransactionModel();
        $transaction = $model->find($id);

        if ($transaction === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Transaksi tidak ditemukan.');
        }

        return view('transactions/form', [
            'title'          => 'Edit Transaksi',
            'transaction'    => $transaction,
            'users'          => (new UserModel())->orderBy('name', 'ASC')->findAll(),
            'products'       => (new ProductModel())->orderBy('product_name', 'ASC')->findAll(),
            'paymentMethods' => $this->paymentMethods,
            'errors'         => session('errors') ?? [],
        ]);
    }

    public function update(int $id)
    {
        $rules = [
            'user_id'        => 'required|integer',
            'product_id'     => 'required|integer',
            'payment_method' => 'required|in_list[Cash,Transfer Bank,E-Wallet]',
            'qty'            => 'required|integer|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $transactionModel = new TransactionModel();
        $productModel     = new ProductModel();
        $current          = $transactionModel->find($id);

        if ($current === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Transaksi tidak ditemukan.');
        }

        $oldProduct = $productModel->find((int) $current['product_id']);
        $newProduct = $productModel->find((int) $this->request->getPost('product_id'));
        $newQty     = (int) $this->request->getPost('qty');

        if ($oldProduct === null || $newProduct === null) {
            return redirect()->back()->withInput()->with('error', 'Produk transaksi tidak valid.');
        }

        $productModel->update($oldProduct['product_id'], [
            'qty_in_stock' => (int) $oldProduct['qty_in_stock'] + (int) $current['qty'],
        ]);

        $refreshedNewProduct = $productModel->find((int) $this->request->getPost('product_id'));

        if ($refreshedNewProduct === null || $newQty > (int) $refreshedNewProduct['qty_in_stock']) {
            $productModel->update($oldProduct['product_id'], [
                'qty_in_stock' => (int) $oldProduct['qty_in_stock'],
            ]);

            return redirect()->back()->withInput()->with('error', 'Qty melebihi stok produk.');
        }

        $transactionModel->update($id, $this->request->getPost(['user_id', 'product_id', 'payment_method', 'qty']));
        $productModel->update($refreshedNewProduct['product_id'], [
            'qty_in_stock' => (int) $refreshedNewProduct['qty_in_stock'] - $newQty,
        ]);

        return redirect()->to('/transactions')->with('message', 'Transaksi berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $transactionModel = new TransactionModel();
        $productModel     = new ProductModel();
        $transaction      = $transactionModel->find($id);

        if ($transaction !== null) {
            $product = $productModel->find((int) $transaction['product_id']);

            if ($product !== null) {
                $productModel->update($product['product_id'], [
                    'qty_in_stock' => (int) $product['qty_in_stock'] + (int) $transaction['qty'],
                ]);
            }

            $transactionModel->delete($id);
        }

        return redirect()->to('/transactions')->with('message', 'Transaksi berhasil dihapus.');
    }
}
