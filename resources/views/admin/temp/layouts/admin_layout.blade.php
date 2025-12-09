<!-- resources/views/admin/layouts/admin_layout.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Administration</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('img/sigle-choupette.png') }}">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
    /* Couleurs pastel */
:root {
  --pastel-blue: #a8d8ea;
  --pastel-pink: #ffcad4;
  --pastel-mint: #b1e8c7;
  --pastel-lavender: #d6d4e0;
  --pastel-yellow: #fff1ac;

  --dark-blue: #3a6ea5;
  --dark-pink: #804251;
  --dark-green: #4b8b6e;

  --delete-btn-color: #dc3545;
  --delete-btn-hover: #c82333;

  --bg-color: #acacc9;
  --text-color: #4a4a4a;
}

/* Style général pour le panneau admin */
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: var(--bg-color);
  color: var(--text-color);
  line-height: 1.6;
}

.admin-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

/* En-têtes et titres */
h2 {
  color: var(--dark-blue);
  border-bottom: 2px solid var(--pastel-pink);
  padding-bottom: 0.5rem;
  font-weight: 600;
}

h3 {
  color: var(--dark-pink);
  font-weight: 500;
}

/* Formulaires */
form {
  background: white;
  border-radius: 12px;
  box-shadow: 0 2px 20px rgba(0,0,0,0.05);
  padding: 25px;
  margin-bottom: 20px;
  border: 1px solid var(--pastel-pink);
}

/* Ne pas appliquer ces styles aux formulaires dans les tables */
table form {
  background: transparent;
  box-shadow: none;
  padding: 0;
  margin: 0;
  border: none;
  display: inline;
}

input, select, textarea {
  border: 1px solid #e0e0e0;
  border-radius: 6px;
  padding: 10px;
  transition: all 0.3s;
}

input:focus, select:focus, textarea:focus {
  border-color: var(--pastel-blue);
  outline: none;
  box-shadow: 0 0 0 3px rgba(168, 216, 234, 0.2);
}

/* Tableaux */
table {
  width: 100%;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 2px 15px rgba(0,0,0,0.05);
  background: white;
}

thead {
  background-color: var(--pastel-lavender);
  color: var(--text-color);
}

th {
  font-weight: 600;
  text-transform: uppercase;
  font-size: 0.85rem;
  padding: 15px 12px;
}

td {
  padding: 12px;
}

tr:nth-child(even) {
  background-color: rgba(168, 216, 234, 0.05);
}

/* Boutons */
/* Boutons génériques et d'action */
.btn,
button[type="button"]:not([onclick*="confirm"]),
a.btn,
button[type="submit"]:not([onclick*="confirm"]) {
  padding: 8px 16px;
  border-radius: 8px;
  font-weight: 500;
  transition: all 0.3s;
  border: none;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

/* Bouton modifier */
.btn-edit,
button.btn-edit,
a[href*="edit"] {
  background-color: var(--pastel-blue);
  color: var(--dark-blue);
}

.btn-edit:hover,
button.btn-edit:hover,
a[href*="edit"]:hover {
  background-color: #8fc9e0;
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* Bouton principal (ajouter, enregistrer) */
.btn-primary,
button[type="submit"]:not([onclick*="confirm"]) {
  background-color: var(--pastel-mint);
  color: var(--dark-green);
}

.btn-primary:hover,
button[type="submit"]:not([onclick*="confirm"]):hover {
  background-color: #9ed9b5;
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* BOUTONS SUPPRIMER - Conserver le style rectangulaire rouge */
form button[onclick*="confirm"],
button[onclick*="confirm"],
form button[type="submit"][onclick*="confirm"] {
  background-color: var(--delete-btn-color) !important;
  color: white !important;
  padding: 5px 10px !important;
  border: none !important;
  border-radius: 4px !important;
  cursor: pointer !important;
  transition: background-color 0.2s !important;
}

form button[onclick*="confirm"]:hover,
button[onclick*="confirm"]:hover,
form button[type="submit"][onclick*="confirm"]:hover {
  background-color: var(--delete-btn-hover) !important;
}

/* Onglets */
.tabs {
  display: flex;
  margin-bottom: 20px;
  border-bottom: 1px solid var(--pastel-pink);
  padding-bottom: 5px;
}

.tab {
  padding: 10px 20px;
  margin-right: 5px;
  cursor: pointer;
  border-radius: 8px 8px 0 0;
  background: white;
  color: var(--text-color);
  transition: all 0.3s;
  border: 1px solid transparent;
}

.tab.active {
  background-color: var(--pastel-pink);
  color: var(--dark-pink);
  border-bottom: none;
  box-shadow: 0 -2px 5px rgba(0,0,0,0.05);
}

.tab:hover:not(.active) {
  background-color: #f9f9f9;
  border-color: var(--pastel-pink);
}

/* Messages */
.alert-success {
  background-color: var(--pastel-mint);
  color: var(--dark-green);
  border-left: 4px solid var(--dark-green);
  padding: 15px;
  border-radius: 8px;
  margin-bottom: 20px;
}

.alert-danger {
  background-color: var(--pastel-pink);
  color: var(--dark-pink);
  border-left: 4px solid var(--dark-pink);
  padding: 15px;
  border-radius: 8px;
  margin-bottom: 20px;
}
    </style>
    @yield('styles')
</head>
<body>

    <div style="position: fixed; top: 10%; right: 47%; z-index: 1000;">
        <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" style="background: #dc3545; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">
                Se déconnecter
            </button>
        </form>
    </div>


    <div class="admin-temp" style="padding: 20px; margin-top: 250px;">
        @if(session('success'))
            <div class="alert-success" style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        @yield('content')
    </div>


   <script>
    function toggleEditNews(id) {
        const row = document.getElementById('news-row-' + id);
        const editRow = document.getElementById('news-edit-' + id);

        if (editRow.style.display === 'none') {
            editRow.style.display = 'table-row';
            row.style.backgroundColor = '#f8f9fa';
        } else {
            editRow.style.display = 'none';
            row.style.backgroundColor = '';
        }
    }

    function toggleEditRealisation(id) {
        const row = document.getElementById('realisation-row-' + id);
        const editRow = document.getElementById('realisation-edit-' + id);

        if (editRow.style.display === 'none') {
            editRow.style.display = 'table-row';
            row.style.backgroundColor = '#f8f9fa';
        } else {
            editRow.style.display = 'none';
            row.style.backgroundColor = '';
        }
    }

    function showRealisations(category) {
        // Mettre à jour l'apparence des onglets
        document.querySelectorAll('.realisation-tab').forEach(tab => {
            tab.style.borderBottom = 'none';
            tab.style.fontWeight = 'normal';
            tab.style.color = '#495057';
        });

        const activeTab = document.getElementById('tab-' + category);
        activeTab.style.borderBottom = '2px solid #007bff';
        activeTab.style.fontWeight = 'bold';
        activeTab.style.color = '#007bff';

        // Filtrer les lignes du tableau
        const rows = document.querySelectorAll('.realisation-row');
        rows.forEach(row => {
            if (category === 'all' || row.classList.contains(category)) {
                row.style.display = row.id.includes('edit') ? (row.style.display === 'table-row' ? 'table-row' : 'none') : 'table-row';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Initialiser l'affichage sur "Toutes" au chargement
    document.addEventListener('DOMContentLoaded', function() {
        showRealisations('all');
    });
   </script>
</body>
</html>
