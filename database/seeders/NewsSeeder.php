<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('news')->insert([
            [
                'id' => 1,
                'title' => 'Nouveaux tissus éco-responsables',
                'slug' => 'nouveaux-tissus-eco-responsables',
                'short_content' => 'Découvrez notre nouvelle collection de tissus certifiés biologiques et recyclés. Des matières durables aux couleurs tendance qui allient style et respect de l\'environnement.',
                'full_content' => 'Nous sommes ravis de vous présenter notre nouvelle gamme de tissus éco-responsables, soigneusement sélectionnés pour leur qualité et leur impact environnemental minimal. Cette collection comprend des cotons biologiques certifiés GOTS, des lins cultivés sans pesticides, et des tissus innovants fabriqués à partir de bouteilles plastiques recyclées.',
                'image_path' => 'storage/news/tissus-eco.jpg',
                'active' => true,
                'has_full_content' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'id' => 2,
                'title' => 'Ateliers d\'initiation à la couture',
                'slug' => 'ateliers-initiation-couture',
                'short_content' => 'À partir du 15 mars, rejoignez nos ateliers d\'initiation à la couture pour débutants. Apprenez les bases en petit groupe dans une ambiance conviviale, tous les samedis de 14h à 16h.',
                'full_content' => 'Vous avez toujours voulu apprendre à coudre mais vous ne savez pas par où commencer ? Nos ateliers d\'initiation sont parfaits pour vous ! En petit groupe de 5 personnes maximum, vous découvrirez les bases de la couture dans une ambiance détendue et bienveillante.',
                'image_path' => 'storage/news/atelier-couture.jpg',
                'active' => true,
                'has_full_content' => true,
                'created_at' => $now->subDays(2),
                'updated_at' => $now->subDays(2)
            ],
            [
                'id' => 3,
                'title' => 'Promotion sur les articles de mercerie',
                'slug' => 'promotion-articles-mercerie',
                'short_content' => '-20% sur toute notre gamme de boutons, rubans et fermetures éclair jusqu\'à la fin du mois ! L\'occasion idéale de refaire votre stock d\'accessoires de couture à prix réduit.',
                'full_content' => null,
                'image_path' => 'storage/news/promo-mercerie.jpg',
                'active' => true,
                'has_full_content' => false,
                'created_at' => $now->subDays(5),
                'updated_at' => $now->subDays(5)
            ],
        ]);
    }
}
