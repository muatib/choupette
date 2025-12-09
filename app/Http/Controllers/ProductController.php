<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
{
    // Récupérer toutes les catégories
    $categories = Category::faitMain()->get();
    $accessoryCategories = Category::accessoire()->get();

    // Déterminer quelle section afficher
    $section = $request->get('section', 'faits-main');

    // Base de la requête
    $query = Product::where('active', true);

    // Filtrer par promotions si demandé
    if ($request->has('promo') && $request->promo == 'true') {
        $query->where('is_on_sale', 1)
              ->where('stock', '>', 0);
    }

    // Filtrer par section
    if ($section === 'accessoires') {
        // Trouver les produits des catégories de type 'accessoire'
        $accessoireCategoryIds = $accessoryCategories->pluck('id')->toArray();
        $query->whereIn('category_id', $accessoireCategoryIds);

        // Filtrer par catégorie d'accessoire spécifique
        if ($request->has('category')) {
            $currentCategory = Category::where('slug', $request->category)
                                     ->where('type', 'accessoire')
                                     ->firstOrFail();
            $query->where('category_id', $currentCategory->id);
        }
    } else {
        // Trouver les produits des catégories de type 'fait-main'
        $faitMainCategoryIds = $categories->pluck('id')->toArray();
        $query->whereIn('category_id', $faitMainCategoryIds);

        // Filtrer par catégorie fait-main spécifique
        if ($request->has('category')) {
            $currentCategory = Category::where('slug', $request->category)
                                     ->where('type', 'fait-main')
                                     ->firstOrFail();
            $query->where('category_id', $currentCategory->id);
        }
    }

    $products = $query->get();

    // Passer la variable pour indiquer si on est en mode promo
    $showingPromo = $request->has('promo') && $request->promo == 'true';

    return view('shop.index', compact('products', 'categories', 'accessoryCategories', 'section', 'showingPromo'));
}



    public function show($slug)
{
    $product = Product::where('slug', $slug)->firstOrFail();
    return view('shop.show', compact('product'));
}
public function edit(Product $product)
{
    $categories = Category::all();

    return view('admin.temp.edit', compact('product', 'categories', 'variantTypes'));
}

public function getVariantInfo(Product $product, $variantId)
{
    $variant = $product->variants()->findOrFail($variantId);

    return response()->json([
        'variant' => [
            'id' => $variant->id,
            'price_adjustment' => $variant->price_adjustment,
            'image' => $variant->image ? asset($variant->image) : null,
            'final_price' => $product->price + $variant->price_adjustment,
            'stock' => $variant->stock
        ]
    ]);
}



}
