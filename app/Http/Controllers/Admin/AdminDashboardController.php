<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'productCount'     => Product::count(),
            'categoryCount'    => Category::count(),
            'transactionCount' => Transaction::count(),
        ]);
    }
}
