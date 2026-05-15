<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\TransactionModel;
use App\Models\UserModel;

class Home extends BaseController
{
    public function index(): string
    {
        $userModel        = new UserModel();
        $productModel     = new ProductModel();
        $transactionModel = new TransactionModel();

        $db = db_connect();

        $summary = [
            'userCount'        => $userModel->countAllResults(),
            'productCount'     => $productModel->countAllResults(),
            'transactionCount' => $transactionModel->countAllResults(),
            'totalRevenue'     => (int) ($db->table('transactions t')
                ->select('COALESCE(SUM(t.qty * p.price), 0) AS total_revenue', false)
                ->join('products p', 'p.product_id = t.product_id')
                ->get()
                ->getRow('total_revenue') ?? 0),
        ];

        $recentTransactions = $db->table('transactions t')
            ->select('t.transaction_id, u.name, p.product_name, t.payment_method, t.qty, p.price')
            ->join('users u', 'u.user_id = t.user_id')
            ->join('products p', 'p.product_id = t.product_id')
            ->orderBy('t.transaction_id', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        return view('dashboard/index', [
            'summary'            => $summary,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
