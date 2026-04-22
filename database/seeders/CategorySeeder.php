<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Secteur IT',
                'slug' => 'secteur-it',
                'description' => 'Testez vos connaissances en informatique, programmation, réseaux et cybersécurité.',
                'icon' => '💻',
                'color' => '#6366f1',
            ],
            [
                'name' => 'Culture Générale',
                'slug' => 'culture-generale',
                'description' => 'Des questions variées sur l\'histoire, la géographie, les sciences et bien plus.',
                'icon' => '🌍',
                'color' => '#10b981',
            ],
            [
                'name' => 'Musique',
                'slug' => 'musique',
                'description' => 'Artistes, albums, genres musicaux... Montrez que vous êtes un vrai mélomane !',
                'icon' => '🎵',
                'color' => '#f59e0b',
            ],
            [
                'name' => 'Sport',
                'slug' => 'sport',
                'description' => 'Football, basketball, tennis, JO... Êtes-vous un vrai passionné de sport ?',
                'icon' => '⚽',
                'color' => '#ef4444',
            ],
            [
                'name' => 'Science',
                'slug' => 'science',
                'description' => 'Physique, chimie, biologie, astronomie... Repoussez les frontières du savoir.',
                'icon' => '🔬',
                'color' => '#8b5cf6',
            ],
            [
                'name' => 'Cinéma',
                'slug' => 'cinema',
                'description' => 'Films cultes, réalisateurs, acteurs... Le monde du 7ème art n\'a plus de secrets pour vous.',
                'icon' => '🎬',
                'color' => '#ec4899',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
