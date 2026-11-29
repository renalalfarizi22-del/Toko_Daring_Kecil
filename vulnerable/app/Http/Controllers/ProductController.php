<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        if ($q !== '') {
            // Celah Syarat 8 (sengaja): penggabungan string langsung ke query pencarian SQLite.
            $sql = "SELECT * FROM products WHERE name LIKE '%" . $q . "%' OR description LIKE '%" . $q . "%'";
            $products = DB::select($sql);
        } else {
            $products = DB::select('SELECT * FROM products ORDER BY id ASC');
        }

        return view('products.index', [
            'products' => $products,
            'q' => $q,
        ]);
    }

    public function show(int $id): View
    {
        $rows = DB::select('SELECT * FROM products WHERE id = ? LIMIT 1', [$id]);

        if (empty($rows)) {
            abort(404, 'Produk tidak ditemukan.');
        }

        return view('products.show', [
            'product' => $rows[0],
        ]);
    }
}
