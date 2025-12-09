<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryAdminController extends Controller
{
    public function createCategory(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|max:255',
        'description' => 'nullable',
        'parent_id' => 'nullable|exists:categories,id',
        'type' => 'required|in:fait-main,accessoire'
    ]);

    Category::create([
        'name' => $validated['name'],
        'slug' => Str::slug($validated['name']),
        'description' => $validated['description'],
        'parent_id' => $validated['parent_id'],
        'type' => $validated['type']
    ]);

    return redirect()->back()->with('success', 'Catégorie ajoutée avec succès');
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
}
