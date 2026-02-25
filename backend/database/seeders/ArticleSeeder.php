<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Bid;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::truncate();
        Bid::truncate();

        $articles = [
            [
                'title' => 'MacBook Pro M3 14 pouces',
                'description' => 'MacBook Pro 14" avec puce M3, 18GB RAM, 512GB SSD. Acheté en janvier 2025, sous garantie Apple Care+. Livré avec chargeur et boîte d\'origine.',
                'category' => 'electronique',
                'condition' => 'comme_neuf',
                'starting_price' => 1200,
                'current_price' => 1450,
                'seller_name' => 'Pierre D.',
                'status' => 'active',
                'bids_count' => 5,
                'ends_at' => now()->addDays(3),
            ],
            [
                'title' => 'Guitare Fender Stratocaster 1987',
                'description' => 'Fender Stratocaster Made in Japan, année 1987. Micro HSS, manche érable. Quelques traces d\'usure normales. Son incroyable.',
                'category' => 'musique',
                'condition' => 'bon',
                'starting_price' => 800,
                'current_price' => 1150,
                'seller_name' => 'Marc L.',
                'status' => 'active',
                'bids_count' => 8,
                'ends_at' => now()->addDays(1),
            ],
            [
                'title' => 'Collection complète Tintin - Éditions originales',
                'description' => '24 albums Tintin en édition originale Casterman, années 50-70. État variable mais globalement très bon. Pièces de collection rares.',
                'category' => 'livres',
                'condition' => 'bon',
                'starting_price' => 2000,
                'current_price' => 3200,
                'seller_name' => 'Jean-Claude M.',
                'status' => 'active',
                'bids_count' => 12,
                'ends_at' => now()->addDays(5),
            ],
            [
                'title' => 'PS5 + 2 manettes + 5 jeux',
                'description' => 'PlayStation 5 édition standard avec lecteur disque. Inclut 2 manettes DualSense et 5 jeux : Spider-Man 2, God of War Ragnarok, Hogwarts Legacy, FF16, Elden Ring.',
                'category' => 'jeux',
                'condition' => 'bon',
                'starting_price' => 350,
                'current_price' => 420,
                'seller_name' => 'Lucas T.',
                'status' => 'active',
                'bids_count' => 6,
                'ends_at' => now()->addDays(2),
            ],
            [
                'title' => 'Vélo Gravel Canyon Grizl CF',
                'description' => 'Canyon Grizl CF SL 7, taille L, groupe Shimano GRX 810. 2500km au compteur. Roues carbone, pneus Schwalbe G-One neufs.',
                'category' => 'sport',
                'condition' => 'comme_neuf',
                'starting_price' => 1800,
                'current_price' => 2100,
                'seller_name' => 'Sophie B.',
                'status' => 'active',
                'bids_count' => 4,
                'ends_at' => now()->addDays(4),
            ],
            [
                'title' => 'Montre Seiko Presage Cocktail Time',
                'description' => 'Seiko Presage SRPD37J1, cadran bleu "Manhattan". Mouvement automatique 4R35, boîtier 40.5mm. Portée 6 mois, état impeccable avec boîte et papiers.',
                'category' => 'mode',
                'condition' => 'comme_neuf',
                'starting_price' => 250,
                'current_price' => 310,
                'seller_name' => 'Thomas R.',
                'status' => 'active',
                'bids_count' => 3,
                'ends_at' => now()->addHours(8),
            ],
            [
                'title' => 'Table basse en chêne massif',
                'description' => 'Table basse artisanale en chêne massif, plateau live-edge. Dimensions 120x60cm, hauteur 40cm. Finition huile naturelle. Pièce unique.',
                'category' => 'maison',
                'condition' => 'neuf',
                'starting_price' => 400,
                'current_price' => 550,
                'seller_name' => 'Atelier Bois & Co',
                'status' => 'active',
                'bids_count' => 7,
                'ends_at' => now()->addDays(6),
            ],
            [
                'title' => 'Drone DJI Mini 4 Pro Fly More Combo',
                'description' => 'DJI Mini 4 Pro avec Fly More Combo : 3 batteries, station de charge, sac de transport. Caméra 4K/60fps, capteurs d\'obstacles 360°. Comme neuf.',
                'category' => 'electronique',
                'condition' => 'comme_neuf',
                'starting_price' => 600,
                'current_price' => 720,
                'seller_name' => 'Karim A.',
                'status' => 'active',
                'bids_count' => 4,
                'ends_at' => now()->addDays(2),
            ],
            [
                'title' => 'Lithographie originale Banksy "Girl with Balloon"',
                'description' => 'Reproduction numérotée 45/150, certificat d\'authenticité inclus. Encadrée sous verre anti-UV, cadre noir mat. Format 50x70cm.',
                'category' => 'art',
                'condition' => 'neuf',
                'starting_price' => 1500,
                'current_price' => 2800,
                'seller_name' => 'Galerie Moderne',
                'status' => 'active',
                'bids_count' => 15,
                'ends_at' => now()->addDays(7),
            ],
            [
                'title' => 'Peugeot 205 GTI 1.9 - 1990',
                'description' => 'Peugeot 205 GTI 1.9L 130ch, rouge Vallelunga. 98 000 km d\'origine, carnet d\'entretien complet. CT OK. Voiture de collection en très bon état.',
                'category' => 'vehicules',
                'condition' => 'bon',
                'starting_price' => 15000,
                'current_price' => 22500,
                'seller_name' => 'Philippe G.',
                'status' => 'active',
                'bids_count' => 18,
                'ends_at' => now()->addDays(10),
            ],
            [
                'title' => 'Appareil photo Fujifilm X-T5 + 18-55mm',
                'description' => 'Fujifilm X-T5 Silver avec objectif XF 18-55mm f/2.8-4. 3000 déclenchements. Boîte complète, garantie jusqu\'en mars 2026.',
                'category' => 'electronique',
                'condition' => 'comme_neuf',
                'starting_price' => 1400,
                'current_price' => 1600,
                'seller_name' => 'Claire V.',
                'status' => 'active',
                'bids_count' => 3,
                'ends_at' => now()->addDays(3),
            ],
            [
                'title' => 'Air Jordan 1 Retro High OG "Chicago" - Taille 43',
                'description' => 'Air Jordan 1 Chicago 2025 reissue, taille 43 EU. Neuves, jamais portées, dans leur boîte d\'origine. Facture Nike incluse.',
                'category' => 'mode',
                'condition' => 'neuf',
                'starting_price' => 180,
                'current_price' => 280,
                'seller_name' => 'Yassine K.',
                'status' => 'active',
                'bids_count' => 11,
                'ends_at' => now()->addDays(1),
            ],
        ];

        foreach ($articles as $article) {
            Article::create($article);
        }
    }
}
