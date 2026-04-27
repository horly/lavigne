<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = [
            ['name' => __('site.categories.red_wines'), 'short' => 'VR'],
            ['name' => __('site.categories.white_wines'), 'short' => 'VB'],
            ['name' => __('site.categories.champagnes'), 'short' => 'CH'],
            ['name' => __('site.categories.whiskies'), 'short' => 'WH'],
            ['name' => __('site.categories.liqueurs'), 'short' => 'LQ'],
            ['name' => __('site.categories.gift_packs'), 'short' => 'PC'],
        ];

        $products = [
            [
                'name' => 'Moët & Chandon Brut Impérial',
                'category' => __('site.product_categories.champagne'),
                'price' => '85 USD',
                'tone' => 'champagne',
            ],
            [
                'name' => 'Johnnie Walker Black Label',
                'category' => __('site.product_categories.whisky'),
                'price' => '45 USD',
                'tone' => 'whisky',
            ],
            [
                'name' => 'Château Margaux Rouge',
                'category' => __('site.product_categories.red_wine'),
                'price' => '120 USD',
                'tone' => 'wine',
            ],
            [
                'name' => 'Baileys Original',
                'category' => __('site.product_categories.liqueur'),
                'price' => '35 USD',
                'tone' => 'liqueur',
            ],
            [
                'name' => 'Veuve Clicquot Brut',
                'category' => __('site.product_categories.champagne'),
                'price' => '95 USD',
                'tone' => 'champagne',
            ],
            [
                'name' => "Jack Daniel's Old No.7",
                'category' => __('site.product_categories.whisky'),
                'price' => '40 USD',
                'tone' => 'whisky',
            ],
        ];

        $benefits = [
            [
                'title' => __('site.benefits.authentic_title'),
                'description' => __('site.benefits.authentic_description'),
            ],
            [
                'title' => __('site.benefits.delivery_title'),
                'description' => __('site.benefits.delivery_description'),
            ],
            [
                'title' => __('site.benefits.payment_title'),
                'description' => __('site.benefits.payment_description'),
            ],
            [
                'title' => __('site.benefits.support_title'),
                'description' => __('site.benefits.support_description'),
            ],
        ];

        return view('home', compact('categories', 'products', 'benefits'));
    }
}
