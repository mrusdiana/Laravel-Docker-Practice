<?php

namespace Database\Seeders;

use App\Models\Recipe;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $recipes = [
            [
                'name' => 'Rendang',
                'description' => 'Rendang adalah hidangan daging yang kaya rempah dengan cita rasa pedas. Hidangan ini berasal dari Minangkabau, Sumatera Barat, Indonesia.',
                'origin' => 'Sumatera Barat',
                'image' => 'https://i.ibb.co/M8x11S1/rendang.jpg',
                'category' => 'Makanan Utama',
            ],
            [
                'name' => 'Sate Ayam Madura',
                'description' => 'Potongan daging ayam yang ditusuk bambu, dibakar, lalu disajikan dengan bumbu kacang kental, kecap manis, dan bawang goreng.',
                'origin' => 'Jawa Timur',
                'image' => 'https://images.unsplash.com/photo-1555126634-323283e090fa?w=800',
                'category' => 'Makanan Utama',
            ],
            [
                'name' => 'Klepon',
                'description' => 'Jajanan tradisional berbentuk bola ketan hijau berisi gula merah cair dan dibalut kelapa parut.',
                'origin' => 'Jawa Tengah',
                'image' => 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=800',
                'category' => 'Jajanan',
            ],
            [
                'name' => 'Es Cendol',
                'description' => 'Minuman segar perpaduan tepung beras hijau, santan gurih, gula aren cair, dan es batu.',
                'origin' => 'Jawa Barat',
                'image' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=800',
                'category' => 'Minuman',
            ],
            [
                'name' => 'Sambal Matah',
                'description' => 'Sambal mentah khas Bali dari irisan bawang merah, cabai rawit, serai, daun jeruk, dan minyak kelapa hangat.',
                'origin' => 'Bali',
                'image' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=800',
                'category' => 'Sambal',
            ],
            [
                'name' => 'Kue Lapis Legit',
                'description' => 'Kue tradisional berlapis-lapis dengan aroma rempah kayu manis, cengkih, dan mentega yang kaya.',
                'origin' => 'Jakarta',
                'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=800',
                'category' => 'Kue',
            ],
            [
                'name' => 'Soto Betawi',
                'description' => 'Soto daging sapi berkuah santan atau susu yang gurih, disajikan bersama tomat, kentang goreng, dan emping.',
                'origin' => 'Jakarta',
                'image' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=800',
                'category' => 'Makanan Utama',
            ],
        ];

        foreach ($recipes as $recipe) {
            Recipe::create($recipe);
        }
    }
}
