<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoucherController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $pelanggan = $user->pelanggan;

        if (!$pelanggan) {
            abort(404, 'Data pelanggan tidak ditemukan.');
        }

        $voucher = $pelanggan->voucher()
            ->orderByDesc('created_at')
            ->get();

        return view('pelanggan.voucher.index', compact('voucher'));
    }
}
