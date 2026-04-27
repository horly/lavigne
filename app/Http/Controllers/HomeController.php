<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = [
            ['name' => 'Vins rouges', 'short' => 'VR'],
            ['name' => 'Vins blancs', 'short' => 'VB'],
            ['name' => 'Champagnes', 'short' => 'CH'],
            ['name' => 'Whiskies', 'short' => 'WH'],
            ['name' => 'Liqueurs', 'short' => 'LQ'],
            ['name' => 'Packs cadeaux', 'short' => 'PC'],
        ];

        $products = [
            [
                'name' => 'Moët & Chandon Brut Impérial',
                'category' => 'Champagne',
                'price' => '85 USD',
                'tone' => 'champagne',
            ],
            [
                'name' => 'Johnnie Walker Black Label',
                'category' => 'Whisky',
                'price' => '45 USD',
                'tone' => 'whisky',
            ],
            [
                'name' => 'Château Margaux Rouge',
                'category' => 'Vin rouge',
                'price' => '120 USD',
                'tone' => 'wine',
            ],
            [
                'name' => 'Baileys Original',
                'category' => 'Liqueur',
                'price' => '35 USD',
                'tone' => 'liqueur',
            ],
            [
                'name' => 'Veuve Clicquot Brut',
                'category' => 'Champagne',
                'price' => '95 USD',
                'tone' => 'champagne',
            ],
            [
                'name' => "Jack Daniel's Old No.7",
                'category' => 'Whisky',
                'price' => '40 USD',
                'tone' => 'whisky',
            ],
        ];

        $benefits = [
            [
                'title' => 'Produits authentiques',
                'description' => 'Une sélection premium pensée pour garantir origine, qualité et confiance.',
            ],
            [
                'title' => 'Livraison rapide',
                'description' => 'Des livraisons à domicile prévues pour servir vos commandes sans friction.',
            ],
            [
                'title' => 'Paiement flexible',
                'description' => 'Paiement à la commande ou à la livraison, avec Mobile Money prévu.',
            ],
            [
                'title' => 'Service client disponible',
                'description' => 'Un accompagnement clair pour choisir, commander et suivre vos achats.',
            ],
        ];

        return view('home', compact('categories', 'products', 'benefits'));
    }
}
