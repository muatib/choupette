<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        DB::table('products')->truncate();

        $products = [
            [
                'name' => 'Ceinture chauffante',
                'slug' => 'ceinture-chauffante',
                'description' => 'Notre ceinture chauffante apporte chaleur et réconfort. Conçue avec des matériaux de qualité, elle permet de soulager les tensions et d\'apporter une chaleur apaisante.',
                'price' => 39.99,
                'stock' => 15,
                'image' => 'img/ceinture chauffante.jpg',
                'active' => true,
                'sku' => 'CEIN001',
                'category' => 'Bien-être',
                'weight' => 0.5,
                'attributes' => json_encode(['matière' => 'textile', 'couleur' => 'beige'])
            ],
            [
                'name' => 'Ensemble personnalisé naissance',
                'slug' => 'ensemble-personnalise-naissance',
                'description' => 'Ensemble naissance complet comprenant des accessoires personnalisables pour bébé. Fabriqué avec des matériaux doux et naturels pour le confort de bébé.',
                'price' => 45.00,
                'stock' => 10,
                'image' => 'img/creations bebe.jpg',
                'active' => true,
                'sku' => 'ENS001',
                'category' => 'Bébé',
                'weight' => 0.3,
                'attributes' => json_encode(['matière' => 'coton bio', 'taille' => 'naissance'])
            ],
            [
                'name' => 'Lingettes réutilisables écologiques',
                'slug' => 'lingettes-reutilisables-ecologiques',
                'description' => 'Lingettes écologiques réutilisables, parfaites pour le démaquillage ou le nettoyage de bébé. Respectueuses de l\'environnement et de la peau.',
                'price' => 15.99,
                'stock' => 25,
                'image' => 'img/lingettes-eco.jpg',
                'active' => true,
                'sku' => 'LING001',
                'category' => 'Écologique',
                'weight' => 0.1,
                'attributes' => json_encode(['matière' => 'bambou', 'quantité' => '6 pièces'])
            ],
            [
                'name' => 'Broderie personnalisée',
                'slug' => 'broderie-personnalisee',
                'description' => 'Service de personnalisation par broderie sur textile. Texte "MAIS, OU, EST, DONC, MON, FI, CAR" avec petit soleil brodé.',
                'price' => 29.99,
                'stock' => 30,
                'image' => 'img/broderie.jpg',
                'active' => true,
                'sku' => 'BROD001',
                'category' => 'Personnalisation',
                'weight' => 0.2,
                'attributes' => json_encode(['type' => 'broderie', 'couleur' => 'marine'])
            ],
            [
                'name' => 'Ensemble salle de bain écologique',
                'slug' => 'ensemble-salle-de-bain-ecologique',
                'description' => 'Ensemble complet d\'accessoires écologiques pour la salle de bain. Comprend des produits réutilisables et respectueux de l\'environnement.',
                'price' => 35.99,
                'stock' => 20,
                'image' => 'img/ensemble-sdb.jpg',
                'active' => true,
                'sku' => 'SDB001',
                'category' => 'Écologique',
                'weight' => 0.4,
                'attributes' => json_encode(['type' => 'kit', 'pièces' => '5'])
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
