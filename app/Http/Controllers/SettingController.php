<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'store_name' => 'Aplikasi Inventori Barang',
            'owner' => 'Muhammad Rifki Ardiansyah',
            'version' => '1.0.0',
            'address' => 'Watudakon, Kendalpayak, Pakisaji Kab Malang',
        ];

        return view('settings.index', compact('settings'));
    }
}