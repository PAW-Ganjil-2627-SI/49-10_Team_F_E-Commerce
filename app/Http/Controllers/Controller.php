<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function show(Produk $produk)
    {
        return view('produk.show', compact('produk'));
    }
}
