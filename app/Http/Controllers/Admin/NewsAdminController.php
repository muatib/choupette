<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsAdminController extends Controller
{
    /**
 * Mettre à jour une actualité
 */

 public function updateNews(Request $request, $id)
 {
     $news = \App\Models\News::findOrFail($id);

     $validated = $request->validate([
         'title' => 'required|max:255',
         'short_content' => 'required',
         'full_content' => 'nullable',
         'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
     ]);

     // Mise à jour des champs textuels
     $news->title = $validated['title'];
     $news->slug = Str::slug($validated['title']);
     $news->short_content = $validated['short_content'];
     $news->full_content = $validated['full_content'];

     // Gestion des cases à cocher
     $news->active = $request->has('active');
     $news->has_full_content = $request->has('has_full_content');

     // Traitement de l'image si une nouvelle est fournie
     if ($request->hasFile('image')) {
         // Supprimer l'ancienne image si elle existe
         if ($news->image_path && file_exists(public_path($news->image_path))) {
             unlink(public_path($news->image_path));
         }

         // Utiliser move() au lieu de store() pour être cohérent
         $imageName = time() . '_news_' . $request->file('image')->getClientOriginalName();
         $request->file('image')->move(public_path('storage/news'), $imageName);
         $news->image_path = 'storage/news/' . $imageName;
     }

     $news->save();

     return redirect()->route('admin.temp.index')->with('success', 'Actualité mise à jour avec succès');
 }

 /**
  * Créer une nouvelle actualité
  */
 public function createNews(Request $request)
 {
     $validated = $request->validate([
         'title' => 'required|max:255',
         'short_content' => 'required',
         'full_content' => 'nullable',
         'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
     ]);

     // Utiliser move() au lieu de store() pour être cohérent
     $imageName = time() . '_news_' . $request->file('image')->getClientOriginalName();
     $request->file('image')->move(public_path('storage/news'), $imageName);
     $imagePath = 'storage/news/' . $imageName;

     \App\Models\News::create([
         'title' => $validated['title'],
         'slug' => Str::slug($validated['title']),
         'short_content' => $validated['short_content'],
         'full_content' => $validated['full_content'],
         'image_path' => $imagePath,
         'active' => (bool)$request->input('active', false),
         'has_full_content' => (bool)$request->input('has_full_content', false)
     ]);

     return redirect()->back()->with('success', 'Actualité ajoutée avec succès');
 }

 /**
  * Supprimer une actualité
  */
 public function deleteNews($id)
 {
     $news = \App\Models\News::findOrFail($id);

     // Supprimer l'image si elle existe
     if ($news->image_path && file_exists(public_path($news->image_path))) {
         unlink(public_path($news->image_path));
     }

     $news->delete();

     return redirect()->back()->with('success', 'Actualité supprimée avec succès');
 }
  }
