<div class="admin-lists" style="margin-top: 40px;">
    <h3>Réalisations</h3>
    <div style="margin-bottom: 20px; background: #f8f9fa; padding: 20px; border-radius: 8px;">
        <form action="{{ route('admin.temp.createRealisation') }}" method="POST" enctype="multipart/form-data" style="display: grid; gap: 15px;">
            @csrf
            <h4 style="margin-bottom: 15px;">Ajouter une réalisation</h4>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                <div>
                    <label>Titre</label>
                    <input type="text" name="title" required style="width: 100%; padding: 8px;">
                </div>
                <div>
                    <label>Catégorie</label>
                    <select name="category" required style="width: 100%; padding: 8px;">
                        <option value="broderie">Broderie personnalisée</option>
                        <option value="custom">Customisation de vêtements</option>
                        <option value="lingettes">Lingettes et paniers</option>
                        <option value="peluche">Vêtements pour peluche</option>
                        <option value="naissance">Cadeaux de naissance</option>
                    </select>
                </div>
            </div>
            <div>
                <label>Description</label>
                <textarea name="description" required style="width: 100%; padding: 8px; height: 100px;"></textarea>
            </div>
            <div>
                <label>Image</label>
                <input type="file" name="image" required accept="image/*" style="width: 100%;">
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <input type="checkbox" name="active" id="realisation-active" checked style="width: 20px; height: 20px;">
                <label for="realisation-active">Actif</label>
            </div>
            <button type="submit" style="background: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; width: fit-content;">
                Ajouter la réalisation
            </button>
        </form>
    </div>

    <!-- Liste des réalisations avec onglets -->
    <div>
       <!-- Onglets pour filtrer par catégorie -->
<div class="tabs">
    <button type="button" onclick="showRealisations('all')" class="tab active" id="tab-all">
        Toutes
    </button>
    <button type="button" onclick="showRealisations('broderie')" class="tab" id="tab-broderie">
        Broderie
    </button>
    <button type="button" onclick="showRealisations('custom')" class="tab" id="tab-custom">
        Customisation
    </button>
    <button type="button" onclick="showRealisations('lingettes')" class="tab" id="tab-lingettes">
        Lingettes
    </button>
    <button type="button" onclick="showRealisations('peluche')" class="tab" id="tab-peluche">
        Peluche
    </button>
    <button type="button" onclick="showRealisations('naissance')" class="tab" id="tab-naissance">
        Naissance
    </button>
</div>

        <!-- Tableau des réalisations -->
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Image</th>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Titre</th>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Catégorie</th>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">État</th>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($realisations as $realisation)
                        <tr class="realisation-row {{ $realisation->category }}" id="realisation-row-{{ $realisation->id }}">
                            <td style="padding: 8px; border-bottom: 1px solid #dee2e6; width: 100px;">
                                <img src="{{ asset($realisation->image_path) }}" alt="{{ $realisation->title }}" style="width: 80px; height: 80px; object-fit: cover;">
                            </td>
                            <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">{{ $realisation->title }}</td>
                            <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">
                                @php
                                    $categoryNames = [
                                        'broderie' => 'Broderie personnalisée',
                                        'custom' => 'Customisation de vêtements',
                                        'lingettes' => 'Lingettes et paniers',
                                        'peluche' => 'Vêtements pour peluche',
                                        'naissance' => 'Cadeaux de naissance'
                                    ];
                                @endphp
                                {{ $categoryNames[$realisation->category] ?? $realisation->category }}
                            </td>
                            <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">
                                <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; background-color: {{ $realisation->active ? '#d4edda' : '#f8d7da' }}; color: {{ $realisation->active ? '#155724' : '#721c24' }};">
                                    {{ $realisation->active ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                            <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">
                                <button type="button" onclick="toggleEditRealisation({{ $realisation->id }})"
                                       style="background: #007bff; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; margin-right: 5px;">
                                    Modifier
                                </button>
                                <form action="{{ route('admin.temp.deleteRealisation', $realisation->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette réalisation ?')"
                                            style="background: #dc3545; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer;">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <!-- Ligne de formulaire d'édition (masquée par défaut) -->
                        <tr id="realisation-edit-{{ $realisation->id }}" style="display: none;" class="realisation-row {{ $realisation->category }}">
                            <td colspan="5" style="padding: 15px; border-bottom: 1px solid #dee2e6; background-color: #f8f9fa;">
                                <form action="{{ route('admin.temp.updateRealisation', $realisation->id) }}" method="POST" enctype="multipart/form-data" style="display: grid; gap: 15px;">
                                    @csrf
                                    @method('PUT')

                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                        <div>
                                            <label>Titre</label>
                                            <input type="text" name="title" value="{{ $realisation->title }}" required style="width: 100%; padding: 8px;">
                                        </div>
                                        <div>
                                            <label>Catégorie</label>
                                            <select name="category" required style="width: 100%; padding: 8px;">
                                                @foreach($categoryNames as $key => $name)
                                                    <option value="{{ $key }}" {{ $realisation->category == $key ? 'selected' : '' }}>
                                                        {{ $name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div>
                                        <label>Description</label>
                                        <textarea name="description" required style="width: 100%; padding: 8px; height: 100px;">{{ $realisation->description }}</textarea>
                                    </div>

                                    <div style="display: grid; grid-template-columns: 1fr 3fr; gap: 15px; align-items: center;">
                                        <div>
                                            <label>Image actuelle</label>
                                            <img src="{{ asset($realisation->image_path) }}" alt="{{ $realisation->title }}" style="width: 100px; height: 100px; object-fit: cover; display: block; margin-top: 5px;">
                                        </div>
                                        <div>
                                            <label>Nouvelle image (optionnel)</label>
                                            <input type="file" name="image" accept="image/*" style="width: 100%;">
                                            <small style="color: #6c757d;">Laissez vide pour conserver l'image actuelle</small>
                                        </div>
                                    </div>

                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <input type="checkbox" name="active" id="active-{{ $realisation->id }}"
                                            {{ $realisation->active ? 'checked' : '' }} style="width: 20px; height: 20px;">
                                        <label for="active-{{ $realisation->id }}">Actif</label>
                                    </div>

                                    <div style="display: flex; gap: 10px;">
                                        <button type="submit" style="background: #28a745; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">
                                            Enregistrer
                                        </button>
                                        <button type="button" onclick="toggleEditRealisation({{ $realisation->id }})" style="background: #6c757d; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">
                                            Annuler
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
