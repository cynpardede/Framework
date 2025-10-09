<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function show($value)
    {
        if (!is_numeric($value)) {
            $type = 'info';
            $message = 'Parameter bukan angka.';
        } else {
            $num = (int) $value;
            $isEven = ($num % 2 === 0);

            $type = $isEven ? 'success' : 'warning';
            $message = $isEven ? 'Nilai ini adalah genap' : 'Nilai ini adalah ganjil';
        }

        return view('produk', compact('type', 'message', 'value'));
    }
}
