<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        dump($products); // выведет данные и продолжит выполнение
        
        return view('products', compact('products'));
    }
}