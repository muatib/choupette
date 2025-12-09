<div class="admin-lists" style="margin-top: 40px;">
    <h3>Actualités</h3>
    <div style="margin-bottom: 20px; background: #f8f9fa; padding: 20px; border-radius: 8px;">
        <form action="{{ route('admin.temp.createNews') }}" method="POST" enctype="multipart/form-data" style="display: grid; gap: 15px;">
            @csrf
            <h4 style="margin-bottom: 15px;">Ajouter une actualité</h4>
            <div>
                <label>Titre</label>
                <input type="text" name="title" required style="width: 100%; padding: 8px;">
            </div>
            <div>
                <label>Contenu court</label>
                <textarea name="short_content" required style="width: 100%; padding: 8px; height: 100px;"></textarea>
            </div>
            <div>
                <label>Contenu complet (optionnel)</label>
                <textarea name="full_content" style="width: 100%; padding: 8px; height: 120px;"></textarea>
            </div>
            <div>
                <label>Image</label>
                <input type="file" name="image" required accept="image/*" style="width: 100%;">
            </div>
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="active" id="news-active-new" checked style="width: 20px; height: 20px;">
                    <label for="news-active-new">Actif</label>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="has_full_content" id="has-full-content-new" style="width: 20px; height: 20px;">
                    <label for="has-full-content-new">Contenu complet présent</label>
                </div>
            </div>
            <button type="submit" style="background: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; width: fit-content;">
                Ajouter l'actualité
            </button>
        </form>
    </div>

    <h3>Actualités existantes</h3>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">ID</th>
                    <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Titre</th>
                    <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Image</th>
                    <th style="text-align: center; padding: 8px; border-bottom: 2px solid #dee2e6;">Actif</th>
                    <th style="text-align: left; padding: 8px; border-bottom: 2px solid #dee2e6;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($news as $item)
                    <tr id="news-row-{{ $item->id }}">
                        <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">{{ $item->id }}</td>
                        <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">{{ $item->title }}</td>
                        <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">
                            @if($item->image_path)
                                <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" style="max-height: 50px;">
                            @else
                                Aucune image
                            @endif
                        </td>
                        <td style="padding: 8px; border-bottom: 1px solid #dee2e6; text-align: center;">
                            <span style="color: {{ $item->active ? 'green' : 'red' }}">
                                {{ $item->active ? 'Oui' : 'Non' }}
                            </span>
                        </td>
                        <td style="padding: 8px; border-bottom: 1px solid #dee2e6;">
                            <button type="button" onclick="toggleEditNews({{ $item->id }})"
                                   style="background: #007bff; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; margin-right: 5px;">
                                Modifier
                            </button>
                            <form action="{{ route('admin.temp.deleteNews', $item->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette actualité ?')"
                                        style="background: #dc3545; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer;">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                    <!-- Ligne de formulaire d'édition (masquée par défaut) -->
                    <tr id="news-edit-{{ $item->id }}" style="display: none;">
                        <td colspan="5" style="padding: 15px; border-bottom: 1px solid #dee2e6; background-color: #f8f9fa;">
                            <form action="{{ route('admin.temp.updateNews', $item->id) }}" method="POST" enctype="multipart/form-data" style="display: grid; gap: 15px;">
                                @csrf
                                @method('PUT')
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                    <div>
                                        <label>Titre</label>
                                        <input type="text" name="title" value="{{ $item->title }}" required style="width: 100%; padding: 8px;">
                                    </div>
                                    <div style="display: flex; flex-direction: column;">
                                        <label>Image actuelle</label>
                                        @if($item->image_path)
                                            <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" style="max-height: 80px; margin-top: 5px;">
                                        @else
                                            <span>Aucune image</span>
                                        @endif
                                    </div>
                                </div>

                                <div>
                                    <label>Contenu court</label>
                                    <textarea name="short_content" required style="width: 100%; padding: 8px; height: 80px;">{{ $item->short_content }}</textarea>
                                </div>

                                <div>
                                    <label>Contenu complet (optionnel)</label>
                                    <textarea name="full_content" style="width: 100%; padding: 8px; height: 120px;">{{ $item->full_content }}</textarea>
                                </div>

                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; align-items: start;">
                                    <div>
                                        <label>Nouvelle image (optionnel)</label>
                                        <input type="file" name="image" accept="image/*" style="width: 100%;">
                                        <small style="color: #6c757d;">Laissez vide pour conserver l'image actuelle</small>
                                    </div>
                                    <div style="display: flex; flex-direction: column; gap: 10px;">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <input type="checkbox" name="active" id="news-active-{{ $item->id }}"
                                                {{ $item->active ? 'checked' : '' }} style="width: 20px; height: 20px;">
                                            <label for="news-active-{{ $item->id }}">Actif</label>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <input type="checkbox" name="has_full_content" id="has-full-content-{{ $item->id }}"
                                                {{ $item->has_full_content ? 'checked' : '' }} style="width: 20px; height: 20px;">
                                            <label for="has-full-content-{{ $item->id }}">Contenu complet présent</label>
                                        </div>
                                    </div>
                                </div>

                                <div style="display: flex; gap: 10px;">
                                    <button type="submit" style="background: #28a745; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">
                                        Enregistrer
                                    </button>
                                    <button type="button" onclick="toggleEditNews({{ $item->id }})" style="background: #6c757d; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">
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
