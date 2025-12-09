<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
{
    $cartItems = session()->get('cart', []);
    $items = collect();
    $subtotal = 0;

    foreach($cartItems as $cartKey => $details) {
        list($productId, $modelName) = explode('_', $cartKey);
        $product = Product::find($productId);
        if($product) {
            $imagePath = $product->image_path; // Image par défaut

            if ($details['model_name'] !== 'modele1') { // Modification ici
                $modelImage = $product->images()
                    ->where('model_name', $details['model_name'])
                    ->first();

                if ($modelImage) {
                    $imagePath = $modelImage->image_path;
                }
            }

            // Pour l'affichage, convertir "modele1" en "Modèle 1"
            $displayModelName = $details['model_name'] === 'modele1' ? 'Modèle 1' : 'Modèle ' . substr($details['model_name'], -1);

            $items->push((object)[
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image_path' => $imagePath,
                'quantity' => $details['quantity'],
                'stock' => $product->stock,
                'model_name' => $displayModelName,
                 'model_name' => $details['model_name']
            ]);
            $subtotal += $product->price * $details['quantity'];
        }
    }

        $total = $subtotal;

        $cart = new \stdClass();
        $cart->items = $items;
        $cart->subtotal = $subtotal;
        $cart->total = $total;
        $cart->getTotal = function() use ($total) {
            return $total;
        };

        if ($items->isEmpty()) {
            return view('shop.cart', ['cart' => $cart, 'cartEmpty' => true]);
        }

        return view('shop.cart', compact('cart', 'items', 'subtotal', 'total'));
    }

    public function add(Request $request)
    {

        $data = $request->isJson() ? $request->json()->all() : $request->all();


        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'model_name' => 'nullable|string'
        ]);

        $product = Product::find($validated['product_id']);
        $modelName = $validated['model_name'] === 'principal' ? 'modele1' : $validated['model_name']; // Modification ici

        if(!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produit non trouvé'
            ]);
        }

        $cart = session()->get('cart', []);
        $cartKey = $validated['product_id'] . '_' . $modelName;

        if(isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity']++;
        } else {
            $cart[$cartKey] = [
                'quantity' => 1,
                'model_name' => $modelName
            ];
        }
        session()->put('cart', $cart);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        if($request->ajax()) {
            return response()->json([
                'success' => true,
                'cartCount' => $cartCount,
                'message' => 'Produit ajouté au panier'
            ]);
        }

        return redirect()->back()->with('success', 'Produit ajouté au panier');
    }
    public function remove(Request $request)
{
    $cart = session()->get('cart', []);
    $cartKey = $request->product_id . '_' . $request->model_name;

    if (isset($cart[$cartKey])) {
        unset($cart[$cartKey]);
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Article supprimé du panier');
    }

    return redirect()->back();
}
    public function update(Request $request)
    {
        $data = $request->json()->all();
        $modelName = $data['model_name'] ?? 'principal';
        $cartKey = $data['product_id'] . '_' . $modelName;

        if($data['product_id'] && $data['quantity']) {
            $cart = session()->get('cart', []);
            if(isset($cart[$cartKey])) {
                $cart[$cartKey]['quantity'] = $data['quantity'];
                session()->put('cart', $cart);
            }
        }

        return response()->json(['success' => true]);
    }



    public function clear()
    {
        session()->forget('cart');
        return response()->json(['success' => true]);
    }

    public function getCartContent()
    {
        $cartItems = session()->get('cart', []);
        $cartContent = [];
        $total = 0;

        foreach($cartItems as $id => $details) {
            $product = Product::find($id);
            if($product) {
                $cartContent[] = [
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $details['quantity'],
                    'model_name' => $details['model_name'] ?? 'principal' // Ajout du model_name
                ];
                $total += $product->price * $details['quantity'];
            }
        }

        return response()->json([
            'cartCount' => array_sum(array_column($cartItems, 'quantity')),
            'cartContent' => $cartContent,
            'total' => $total
        ]);
    }

    public function transferSessionCartToDatabase()
    {
        $sessionCart = session()->get('cart', []);

        if (empty($sessionCart)) {
            return;
        }

        try {
            // Récupère ou crée un panier actif pour l'utilisateur
            $cart = Cart::where('client_id', Auth::id())
                    ->where('status', 'active')
                    ->first();

            if (!$cart) {
                $cart = Cart::create([
                    'client_id' => Auth::id(),
                    'status' => 'active',
                    'last_activity' => now()
                ]);
            }

            // Transfère chaque produit
            foreach ($sessionCart as $productId => $details) {
                $product = Product::find($productId);
                if ($product) {
                    // Vérifie si l'item existe déjà avec le même modèle
                    $existingItem = CartItem::where('cart_id', $cart->id)
                        ->where('product_id', $productId)
                        ->where('model_name', $details['model_name'] ?? 'principal')
                        ->first();

                    if ($existingItem) {
                        // Met à jour la quantité si l'item existe
                        $existingItem->update([
                            'quantity' => $existingItem->quantity + $details['quantity'],
                            'price' => $product->price
                        ]);
                    } else {
                        // Crée un nouvel item si n'existe pas
                        CartItem::create([
                            'cart_id' => $cart->id,
                            'product_id' => $productId,
                            'quantity' => $details['quantity'],
                            'price' => $product->price,
                            'model_name' => $details['model_name'] ?? 'principal' // Ajout du model_name
                        ]);
                    }
                }
            }

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
