@extends('layout.app')

@section('title', 'Modifier le produit')

@section('content')
    <div class="admin-temp" style="padding: 20px; margin-top: 150px;">
        <div style="max-width: 800px; margin: 0 auto; background: #f8f9fa; padding: 20px; border-radius: 8px;">
            <h2 style="margin-bottom: 20px;">Modifier le produit : {{ $product->name }}</h2>

            @if ($errors->any())
                <div
                    style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Affichage des images existantes -->
<div style="margin-top: 15px; margin-bottom: 15px;">
    @if ($product->images)
        <div style="white-space: nowrap; overflow-x: auto;">
            @foreach ($product->images as $image)
                <div style="display: inline-block; vertical-align: top; margin-right: 5px; width: 100px; text-align: center;">
                    <div style="position: relative;">
                        <img src="{{ asset($image->image_path) }}" alt="Image produit"
                            style="width: 100px; height: 100px; object-fit: cover;">
                        <form action="{{ route('admin.temp.deleteProductImage', $image->id) }}" method="POST"
                            style="position: absolute; top: 5px; right: 5px;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette image ?')"
                                style="background: #dc3545; color: white; border: none; border-radius: 50%; width: 20px; height: 20px; padding: 0; line-height: 20px; cursor: pointer; font-size: 16px;">
                                ×
                            </button>
                        </form>
                    </div>
                    <small style="display: block; margin-top: 5px;">
                        @php
                            $modelName = strtolower(trim($image->model_name));
                            if ($modelName === 'modele1') {
                                echo 'Modèle 1';
                            } elseif ($modelName) {
                                echo 'Modèle ' . substr($modelName, -1);
                            } else {
                                echo 'Sans nom';
                            }
                        @endphp
                    </small>
                </div>
            @endforeach
        </div>
    @endif
</div>

            <!-- Formulaire principal -->
            <form action="{{ route('admin.temp.updateProduct', $product->id) }}" method="POST" enctype="multipart/form-data"
                style="display: grid; gap: 15px;">
                @csrf
                @method('PUT')

                <div>
                    <label>Nom du produit</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                        style="width: 100%; padding: 8px;">
                </div>

                <div>
                    <label>Description courte</label>
                    <input type="text" name="short_description"
                        value="{{ old('short_description', $product->short_description) }}" required
                        style="width: 100%; padding: 8px;">
                </div>

                <div>
                    <label>Description complète</label>
                    <textarea name="description" required style="width: 100%; padding: 8px; height: 100px;">{{ old('description', $product->description) }}</textarea>
                </div>

                <div>
                    <label>Prix (€)</label>
                    <input type="number" name="price" step="0.01" value="{{ old('price', $product->price) }}" required
                        style="width: 100%; padding: 8px;">
                </div>

                <div>
                    <label>Produit en promotion</label>
                    <input type="checkbox" name="is_on_sale" value="1"
                        {{ old('is_on_sale', $product->is_on_sale) ? 'checked' : '' }}
                        style="margin-right: 10px;">
                </div>

                <div id="promotion-fields" style="{{ old('is_on_sale', $product->is_on_sale) ? '' : 'display: none;' }}">
                    <div>
                        <label>Prix original (€)</label>
                        <input type="number" name="original_price" step="0.01"
                            value="{{ old('original_price', $product->original_price) }}"
                            style="width: 100%; padding: 8px;">
                    </div>

                    <div>
                        <label>Pourcentage de réduction (%)</label>
                        <input type="number" name="discount_percentage" min="1" max="99"
                            value="{{ old('discount_percentage', $product->discount_percentage) }}"
                            style="width: 100%; padding: 8px;">
                    </div>
                </div>

                <div>
                    <label>Stock</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required
                        style="width: 100%; padding: 8px;">
                </div>

                <div>
                    <label>Catégorie</label>
                    <select name="category_id" required style="width: 100%; padding: 8px;">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

             <!-- Section des images du modèle 1 -->
             <div>
                <h3 style="color: var(--accent-blue); margin-bottom: 15px;">Modèle 1</h3>
                <div>
                    <label>Image principale actuelle</label>
                    <img src="{{ asset($product->image) }}" alt="Image principale actuelle"
                        style="max-width: 200px; display: block; margin: 10px 0;">
                    <label>Nouvelle image principale (optionnel)</label>
                    <input type="file" name="image" accept="image/*" style="width: 100%;">
                </div>

                <div id="principal-images-container" style="margin-top: 15px;">
                    <div class="image-input" style="margin-bottom: 10px;">
                        <label>Photos supplémentaires du modèle 1</label>
                        <input type="file" name="additional_images_principal[]" multiple accept="image/*" style="width: 100%;">
                    </div>
                </div>
            </div>

<!-- Section des images des modèles alternatifs -->
<div style="margin-top: 30px;">
    <h3 style="color: var(--accent-blue); margin-bottom: 15px;">Modèles Alternatifs</h3>
    <div id="alternative-images-container">
        <div class="image-input" style="display: flex; gap: 10px; margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 5px;">
            <div style="flex: 1;">
                <label>Photos du modèle alternatif</label>
                <input type="file" name="additional_images[]" multiple accept="image/*" style="width: 100%;">
            </div>
            <div style="width: 30%;">
                <label>Nom du modèle</label>
                <input type="text" name="model_names[]" placeholder="Nom du modèle" style="width: 100%; padding: 8px;">
            </div>
        </div>
    </div>
    <button type="button" onclick="addAlternativeModelInput()"
        style="background: #28a745; color: white; border: none; padding: 5px 10px; border-radius: 4px; margin-top: 10px;">
        + Ajouter un modèle alternatif
    </button>
</div>

                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit"
                        style="background: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer;">
                        Enregistrer les modifications
                    </button>
                    <a href="{{ route('admin.temp.index') }}"
                        style="background: #6c757d; color: white; padding: 10px; border: none; border-radius: 4px; text-decoration: none;">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-image-btn');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (confirm('Êtes-vous sûr de vouloir supprimer cette image ?')) {
                        const form = this.closest('.delete-image-form');
                        if(form) {
                            form.submit();
                        }
                    }
                });
            });
        });

        function addImageInput() {
    const container = document.getElementById('additional-images-container');
    const template = `
        <div class="image-input" style="display: flex; gap: 10px; margin-bottom: 10px;">
            <div style="flex: 1;">
                <label>Photos du modèle</label>
                <input type="file" name="additional_images[]" multiple accept="image/*" style="width: 100%;">
            </div>
            <div style="width: 30%;">
                <label>Nom du modèle</label>
                <input type="text" name="model_names[]" placeholder="Nom du modèle" style="width: 100%; padding: 8px;">
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', template);
}
function addAlternativeModelInput() {
    const container = document.getElementById('alternative-images-container');
    const template = `
        <div class="image-input" style="display: flex; gap: 10px; margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 5px;">
            <div style="flex: 1;">
                <label>Photos du modèle alternatif</label>
                <input type="file" name="additional_images[]" multiple accept="image/*" style="width: 100%;">
            </div>
            <div style="width: 30%;">
                <label>Nom du modèle</label>
                <input type="text" name="model_names[]" placeholder="Nom du modèle" style="width: 100%; padding: 8px;">
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', template);
}

document.addEventListener('DOMContentLoaded', function() {
        const promoCheckbox = document.querySelector('input[name="is_on_sale"]');
        const promoFields = document.getElementById('promotion-fields');

        promoCheckbox.addEventListener('change', function() {
            promoFields.style.display = this.checked ? 'block' : 'none';
        });
    });

    </script>
@endsection
