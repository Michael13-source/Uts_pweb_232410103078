<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function handleLogin(Request $request)
    {
        $username = $request->input('username', 'Pengguna');
        return redirect()->route('dashboard', ['username' => $username]);
    }

    public function dashboard(Request $request)
    {
        $username = $request->query('username', 'Guest');
        return view('dashboard', ['username' => $username]);
    }

    public function profile(Request $request)
    {
        $username = $request->query('username', 'Guest');
        return view('profile', ['username' => $username]);
    }

    public function pengelolaan(Request $request)
    {
        $data_pengelolaan = [
            [
                'id' => 'P001',
                'nama' => 'Sepatu Lari Pria Sneakers Impor',
                'harga' => 350000,
                'terjual' => '1.2rb',
                'lokasi' => 'Jakarta Barat',
                'img' => 'https://cf.shopee.co.id/file/sg-11134201-22110-8113jl9p80jv5a_tn'
            ],
            [
                'id' => 'P002',
                'nama' => 'Kaos Polos Pria Katun Combed 30s',
                'harga' => 75000,
                'terjual' => '10rb+',
                'lokasi' => 'Bandung',
                'img' => 'https://cf.shopee.co.id/file/id-11134207-7qula-lf05lx3s91q629_tn'
            ],
            [
                'id' => 'P003',
                'nama' => 'TWS F9 Bluetooth 5.0 Earphone',
                'harga' => 120000,
                'terjual' => '8.5rb',
                'lokasi' => 'Surabaya',
                'img' => 'https://cf.shopee.co.id/file/062d6e9386d061536b761f00f073f054_tn'
            ],
            [
                'id' => 'P004',
                'nama' => 'Tas Ransel Laptop Pria Wanita',
                'harga' => 210000,
                'terjual' => '5.7rb',
                'lokasi' => 'Tangerang',
                'img' => 'https://cf.shopee.co.id/file/sg-11134201-22120-kbyzjl50wflv0c_tn'
            ],
        ];

        $username = $request->query('username', 'Guest');

        return view('pengelolaan', [
            'list_produk' => $data_pengelolaan,
            'username' => $username
        ]);
    }
}