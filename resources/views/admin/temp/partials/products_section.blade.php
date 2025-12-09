<div class="admin-sections" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <!-- Formulaire d'ajout de produit -->
    <div class="admin-section" style="background: #f8f9fa; padding: 20px; border-radius: 8px;">
        <h2 style="margin-bottom: 20px;">Ajouter un produit</h2>
        <form action="{{ route('admin.temp.createProduct') }}" method="POST" enctype="multipart/form-data" style="display: grid; gap: 15px;">
            @csrf
            <div>
                <label>Nom du produit</label>
                <input type="text" name="name" required style="width: 100%; padding: 8px;">
            </div>

            <div>
                <label>Description courte</label>
                <input type="text" name="short_description" required style="width: 100%; padding: 8px;">
            </div>

            <div>
                <label>Description complète</label>
                <textarea name="description" required style="width: 100%; padding: 8px; height: 100px;"></textarea>
            </div>

            <div>
                <label>Prix (€)</label>
                <input type="number" name="price" step="0.01" required style="width: 100%; padding: 8px;">
            </div>

            <div>
                <label>Stock</label>
                <input type="number" name="stock" required style="width: 100%; padding: 8px;">
            </div>

            <div>
                <label>Catégorie</label>
                <select name="category_id" required style="width: 100%; padding: 8px;">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                            ({{ $category->type == 'accessoire' ? 'Accessoire' : 'Fait main' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Image</label>
                <input type="file" name="image" required accept="image/*" style="width: 100%;">
            </div>

            <button type="submit" style="background: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer;">
                Ajouter le produit
            </button>
        </form>
    </div>

    <!-- Formulaire d'ajout de catégorie -->
    <div class="admin-section" style="background: #f8f9fa; padding: 20px; border-radius: 8px;">
        <h2 style="margin-bottom: 20px;">Ajouter une catégorie</h2>
        <form action="{{ route('admin.temp.createCategory') }}" method="POST" style="display: grid; gap: 15px;">
            @csrf
            <div>
                <label>Nom de la catégorie</label>
                <input type="text" name="name" required style="width: 100%; padding: 8px;">
            </div>

            <div>
                <label>Description</label>
                <textarea name="description" style="width: 100%; padding: 8px; height: 100px;"></textarea>
            </div>

            <div>
                <label>Type de catégorie</label>
                <select name="type" required style="width: 100%; padding: 8px;">
                    <option value="fait-main">Article fait main</option>
                    <option value="accessoire">Accessoire (revente)</option>
                </select>
            </div>

            <div>
                <label>Catégorie parente (optionnel)</label>
                <select name="parent_id" style="width: 100%; padding: 8px;">
                    <option value="">Aucune</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                            ({{ $category->type == 'accessoire' ? 'Accessoire' : 'Fait main' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" style="background: #28a745; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer;">
                Ajouter la catégorie
            </button>
        </form>
    </div>
</div>

<!-- Liste des éléments existants -->
<div class="admin-lists" style="margin-top: 40px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <!-- Liste des produits -->
    <div class="admin-list">
        <h3>Produits existants</h3>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Nom</th>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Prix</th>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Stock</th>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Catégorie</th>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">{{ $product->name }}</td>
                            <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">{{ number_format($product->price, 2, ',', ' ') }} €</td>
                            <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">{{ $product->stock }}</td>
                            <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">
                                @php
                                    $categoryName = 'Sans catégorie';
                                    $categoryType = '';

                                    if ($product->category_id) {
                                        $category = App\Models\Category::find($product->category_id);
                                        if ($category) {
                                            $categoryName = $category->name;
                                            $categoryType = $category->type == 'accessoire' ? 'Accessoire' : 'Fait main';
                                        }
                                    }
                                @endphp

                                {{ $categoryName }}
                                @if($categoryType)
                                    <span style="font-size: 0.8em; color: #6c757d;">
                                        ({{ $categoryType }})
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">
                                <a href="{{ route('admin.temp.editProduct', $product->id) }}"
                                    style="background: #007bff; color: white; padding: 5px 10px; border: none; border-radius: 4px; text-decoration: none; margin-right: 5px; display: inline-block;">
                                    Modifier
                                </a>
                                <form action="{{ route('admin.temp.deleteProduct', $product->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Êtes-vous sûr ?')"
                                            style="background: #dc3545; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer;">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Liste des catégories -->
    <div class="admin-list">
        <h3>Catégories existantes</h3>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Nom</th>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Type</th>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Parent</th>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">{{ $category->name }}</td>
                            <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">
                                {{ $category->type == 'accessoire' ? 'Accessoire' : 'Fait main' }}
                            </td>
                            <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">
                                {{ $category->parent ? $category->parent->name : '-' }}
                            </td>
                            <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">
                                <form action="{{ route('admin.temp.deleteCategory', $category->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Êtes-vous sûr ? Les produits seront déplacés vers la catégorie parente.')"
                                            style="background: #dc3545; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer;">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
