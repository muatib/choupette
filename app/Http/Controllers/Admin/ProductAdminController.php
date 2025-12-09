<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductAdminController extends Controller
{
    public function createProduct(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|max:255',
        'description' => 'required',
        'short_description' => 'required|max:255',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'category_id' => 'required|exists:categories,id',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    // Utiliser move() au lieu de store() pour être cohérent
    $imageName = time() . '_main_' . $request->file('image')->getClientOriginalName();
    $request->file('image')->move(public_path('storage/products'), $imageName);
    $imagePath = 'storage/products/' . $imageName;

    Product::create([
        'name' => $validated['name'],
        'slug' => Str::slug($validated['name']),
        'description' => $validated['description'],
        'short_description' => $validated['short_description'],
        'price' => $validated['price'],
        'stock' => $validated['stock'],
        'category_id' => $validated['category_id'],
        'image' => $imagePath,
        'active' => true,
        'sku' => 'SKU-' . Str::random(8)
    ]);

    return redirect()->back()->with('success', 'Produit ajouté avec succès');
}

public function deleteProduct($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Produit supprimé avec succès');
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);

        // Déplacer les produits vers la catégorie parente ou null
        Product::where('category_id', $id)
            ->update(['category_id' => $category->parent_id]);

        $category->delete();
        return redirect()->back()->with('success', 'Catégorie supprimée avec succès');
    }

    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.temp.edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, $id)
{
    $product = Product::findOrFail($id);

    // Validation de base
    $validated = $request->validate([
        'name' => 'required|max:255',
        'description' => 'required',
        'short_description' => 'required|max:255',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'additional_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'additional_images_principal.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'model_names.*' => 'nullable|string|max:255',
        'is_on_sale' => 'nullable',
        'original_price' => 'nullable|numeric|min:0',
        'discount_percentage' => 'nullable|integer|min:1|max:99'
    ]);

    // Déterminer si c'est en promotion
    $isOnSale = isset($request->is_on_sale);

    // Mettre à jour les données de base du produit
    $product->name = $validated['name'];
    $product->description = $validated['description'];
    $product->short_description = $validated['short_description'];
    $product->stock = $validated['stock'];
    $product->category_id = $validated['category_id'];

    // Gérer la promotion
    if ($isOnSale && isset($request->original_price) && isset($request->discount_percentage)) {
        $originalPrice = floatval($request->original_price);
        $discountPercentage = intval($request->discount_percentage);

        // Stocker les données de promotion
        $product->is_on_sale = true;
        $product->original_price = $originalPrice;
        $product->discount_percentage = $discountPercentage;

        // IMPORTANT: Calculer et stocker le prix réduit
        $reducedPrice = $originalPrice * (1 - ($discountPercentage / 100));
        $product->price = round($reducedPrice, 2);
    } else {
        // Pas de promotion - CORRECTION: utiliser le prix du formulaire
        $product->is_on_sale = false;

        // Si le produit était précédemment en promotion et qu'on enlève la promotion,
        // utiliser le prix original comme nouveau prix (s'il existe)
        if (!$isOnSale && $product->is_on_sale && $product->original_price > 0) {
            $product->price = $product->original_price;
        } else {
            // Sinon utiliser le prix du formulaire
            $product->price = floatval($validated['price']);
        }

        // Réinitialiser les données de promotion
        $product->original_price = null;
        $product->discount_percentage = null;
    }

    $product->save();

    // Gestion de l'image principale si une nouvelle est fournie
    if ($request->hasFile('image')) {
        // Supprimer l'ancienne image si elle existe
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        // Enregistrer la nouvelle image principale
        $imageName = time() . '_main_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('storage/products'), $imageName);
        $product->image = 'storage/products/' . $imageName;
        $product->save();
    }

    // Gestion des images supplémentaires du modèle principal
    if ($request->hasFile('additional_images_principal')) {
        foreach ($request->file('additional_images_principal') as $image) {
            $imageName = time() . '_principal_' . $image->getClientOriginalName();
            $image->move(public_path('storage/products'), $imageName);
            $product->images()->create([
                'image' => 'storage/products/' . $imageName,
                'order' => $product->images()->count(),
                'model_name' => 'modele1'
            ]);
        }
    }

    // Gestion des images des modèles alternatifs
    if ($request->hasFile('additional_images')) {
        $modelNames = $request->model_names ?? [];

        foreach ($request->file('additional_images') as $key => $image) {
            if (!empty($modelNames[$key])) {
                $imageName = time() . '_' . $modelNames[$key] . '_' . $image->getClientOriginalName();
                $image->move(public_path('storage/products'), $imageName);

                $product->images()->create([
                    'image' => 'storage/products/' . $imageName,
                    'order' => $product->images()->count(),
                    'model_name' => $modelNames[$key]
                ]);
            }
        }
    }

    return redirect()->route('admin.temp.index')->with('success', 'Produit mis à jour avec succès');
}

    public function deleteProductImage($id)
    {
        try {
            $image = ProductImage::findOrFail($id);
            $productId = $image->product_id;

            if (Storage::disk('public')->exists(str_replace('storage/', '', $image->image))) {
                Storage::disk('public')->delete(str_replace('storage/', '', $image->image));
            }

            $image->delete();

            return redirect()->back()->with('success', 'Image supprimée avec succès');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la suppression de l\'image');
        }
    }
}
