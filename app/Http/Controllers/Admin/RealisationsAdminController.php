<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Realisation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RealisationsAdminController extends Controller
{

    public function index()
    {
        $realisations = \App\Models\Realisation::orderBy('category')->orderBy('order')->get();
        $categories = \App\Models\Realisation::getAllCategories();

        return view('pages.static.realisations', compact('realisations', 'categories'));
    }

    /**
 * Afficher la liste des réalisations
 */
public function realisations()
{
    $realisations = \App\Models\Realisation::orderBy('category')->orderBy('order')->get();
    $categories = \App\Models\Realisation::getAllCategories();

    return view('admin.temp.realisations', compact('realisations', 'categories'));
}



/**
 * Créer une nouvelle réalisation
 */
/**
 * Créer une nouvelle réalisation
 */
public function createRealisation(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|max:255',
        'description' => 'required',
        'category' => 'required|max:255',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    // Utiliser move() pour être cohérent avec vos autres méthodes
    $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
    $request->file('image')->move(public_path('storage/realisations'), $imageName);
    $imagePath = 'storage/realisations/' . $imageName;

    // Déterminer l'ordre
    $maxOrder = \App\Models\Realisation::where('category', $validated['category'])->max('order') ?? 0;

    \App\Models\Realisation::create([
        'title' => $validated['title'],
        'description' => $validated['description'],
        'category' => $validated['category'],
        'image_path' => $imagePath,
        'order' => $maxOrder + 1,
        'active' => (bool)$request->input('active', false)
    ]);

    return redirect()->back()->with('success', 'Réalisation ajoutée avec succès');
}

/**
 * Mettre à jour une réalisation
 */
public function updateRealisation(Request $request, $id)
{
    $realisation = \App\Models\Realisation::findOrFail($id);

    $validated = $request->validate([
        'title' => 'required|max:255',
        'description' => 'required',
        'category' => 'required|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    // Mise à jour des champs textuels
    $realisation->title = $validated['title'];
    $realisation->description = $validated['description'];
    $realisation->category = $validated['category'];
    $realisation->active = (bool)$request->input('active', false);

    // Traitement de l'image si une nouvelle est fournie
    if ($request->hasFile('image')) {
        // Supprimer l'ancienne image si elle existe
        if ($realisation->image_path && file_exists(public_path($realisation->image_path))) {
            unlink(public_path($realisation->image_path));
        }

        // Enregistrer la nouvelle image
        $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('storage/realisations'), $imageName);
        $realisation->image_path = 'storage/realisations/' . $imageName;
    }

    $realisation->save();

    return redirect()->route('admin.temp.index')->with('success', 'Réalisation mise à jour avec succès');
}

/**
 * Supprimer une réalisation
 */
public function deleteRealisation($id)
{
    $realisation = \App\Models\Realisation::findOrFail($id);

    // Supprimer l'image si elle existe
    if ($realisation->image_path && file_exists(public_path($realisation->image_path))) {
        unlink(public_path($realisation->image_path));
    }

    $realisation->delete();

    return redirect()->back()->with('success', 'Réalisation supprimée avec succès');
}

/**
 * Mettre à jour l'ordre des réalisations
 */
public function updateRealisationOrder(Request $request)
{
    $validated = $request->validate([
        'items' => 'required|array',
        'items.*.id' => 'required|exists:realisations,id',
        'items.*.order' => 'required|integer'
    ]);

    foreach ($validated['items'] as $item) {
        \App\Models\Realisation::findOrFail($item['id'])->update(['order' => $item['order']]);
    }

    return response()->json(['success' => true]);
}
}
