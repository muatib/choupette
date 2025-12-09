<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\News;
use App\Models\Realisation;

class DashboardAdminController extends Controller
{
    public function index() {
        $products = Product::with('category')->latest()->get();
        $categories = Category::all();
        $news = \App\Models\News::latest()->get();
        $realisations = \App\Models\Realisation::orderBy('category')->orderBy('order')->get();

        if ($products === null || $categories === null) {
            return redirect()->back()->with('error', 'Erreur lors de la récupération des produits et des catégories');
        }

        return view('admin.temp.index', compact('products', 'categories', 'news', 'realisations'));
    }
}
