<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        // contoh data dummy (nanti bisa dari database)
        $orders = [
            ['id' => 1, 'product' => 'Sabun Wajah', 'qty' => 2, 'total' => 50000],
            ['id' => 2, 'product' => 'Shampoo', 'qty' => 1, 'total' => 20000],
        ];
        return view('orders.index', compact('orders'));
    }
}
