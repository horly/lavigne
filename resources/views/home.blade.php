@extends('layouts.public')

@section('title', 'LA VIGNE - Votre cave premium en ligne')

@section('content')
    <header class="site-header fixed-top">
        <nav class="navbar navbar-expand-xl navbar-dark">
            <div class="container-fluid site-nav px-3 px-lg-5">
                <a class="navbar-brand brand-mark" href="{{ route('home') }}" aria-label="Accueil LA VIGNE">
                    <img src="{{ asset('images/logo-lavigne.png') }}" alt="LA VIGNE - Vins & Whiskys">
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Afficher le menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse main-navigation" id="mainNavigation">
                    <ul class="navbar-nav primary-menu mb-2 mb-xl-0">
                        <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Accueil</a></li>
                        <li class="nav-item"><a class="nav-link" href="#produits">Produits</a></li>
                        <li class="nav-item"><a class="nav-link" href="#categories">Categories</a></li>
                        <li class="nav-item"><a class="nav-link" href="#promotions">Promotions</a></li>
                        <li class="nav-item"><a class="nav-link" href="#livraison">Livraison</a></li>
                        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    </ul>

                    <div class="nav-actions">
                        <form class="nav-search" action="#" role="search">
                            <label class="visually-hidden" for="site-search">Rechercher</label>
                            <input id="site-search" type="search" placeholder="Rechercher..." aria-label="Rechercher un produit">
                            <button type="submit" aria-label="Lancer la recherche">
                                <span class="search-icon"></span>
                            </button>
                        </form>
                        <span class="nav-divider"></span>
                        <a href="{{ route('admin.login') }}" class="admin-nav-link">Admin</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero-section">
            <div class="hero-content">
                <p class="section-kicker">Vins & whiskys premium</p>
                <h1 class="hero-title">LA VIGNE</h1>
                <p class="hero-subtitle">Votre cave premium en ligne</p>
                <p class="hero-copy">
                    Une sélection élégante de vins, champagnes, whiskies, liqueurs et coffrets premium, pensée pour la commande en ligne et la livraison à domicile.
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3">
                    <a href="#produits" class="btn btn-light btn-lg">Decouvrir le catalogue</a>
                    <a href="#promotions" class="btn btn-outline-light btn-lg">Voir les promotions</a>
                </div>
            </div>

            <div class="hero-product" aria-label="Bouteille premium LA VIGNE">
                <div class="glass-shape"></div>
                <div class="hero-bottle">
                    <span class="bottle-neck"></span>
                    <span class="bottle-body"></span>
                    <span class="bottle-label">LA VIGNE</span>
                </div>
                <div class="hero-box">
                    <span>Selection</span>
                    <strong>Premium</strong>
                </div>
            </div>
        </section>

        <section id="promotions" class="deal-strip">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-4">
                        <p class="deal-kicker">Deal de la semaine</p>
                        <h2>Collection spéciale à prix premium</h2>
                    </div>
                    <div class="col-lg-5">
                        <div class="countdown">
                            <div><strong>29</strong><span>Jours</span></div>
                            <div><strong>23</strong><span>Heures</span></div>
                            <div><strong>51</strong><span>Minutes</span></div>
                            <div><strong>41</strong><span>Secondes</span></div>
                        </div>
                    </div>
                    <div class="col-lg-3 text-lg-end">
                        <a href="#produits" class="btn btn-outline-gold">Explorer les produits</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="categories" class="section-pad category-section">
            <div class="container">
                <div class="row g-4 justify-content-between">
                    @foreach ($categories as $category)
                        <div class="col-6 col-md-4 col-lg-2">
                            <a href="#produits" class="category-bubble">
                                <span class="category-image">{{ $category['short'] }}</span>
                                <strong>{{ $category['name'] }}</strong>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section-pad featured-section">
            <div class="container">
                <div class="section-heading split-heading">
                    <div>
                        <p class="section-kicker text-muted-kicker">Special items</p>
                        <h2>Featured <strong>products</strong></h2>
                    </div>
                    <a href="#produits" class="view-link">Voir plus</a>
                </div>

                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="mini-list">
                            @foreach (array_slice($products, 0, 4) as $product)
                                <article class="mini-product">
                                    <div class="mini-bottle {{ $product['tone'] }}"></div>
                                    <div>
                                        <span>{{ $product['category'] }}</span>
                                        <h3>{{ $product['name'] }}</h3>
                                    </div>
                                    <strong>{{ $product['price'] }}</strong>
                                </article>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <article class="promo-banner promo-tall">
                            <span>Produit de la semaine</span>
                            <h3>Jack Daniel's Old No.7</h3>
                            <p>start from <strong>$99</strong></p>
                            <a href="#produits" class="btn btn-light">Shop now</a>
                        </article>
                    </div>
                    <div class="col-lg-4">
                        <div class="promo-stack">
                            <article class="promo-banner promo-red">
                                <span>Up to 30% off</span>
                                <h3>Scotch whisky</h3>
                                <a href="#produits" class="btn btn-light">Shop now</a>
                            </article>
                            <article class="promo-banner promo-purple">
                                <span>Only this week</span>
                                <h3>Collection champagne</h3>
                                <a href="#produits" class="btn btn-light">View collection</a>
                            </article>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="produits" class="section-pad products-section">
            <div class="container">
                <div class="section-heading split-heading">
                    <div>
                        <p class="section-kicker text-muted-kicker">Nouveautés premium</p>
                        <h2>Produits <strong>populaires</strong></h2>
                    </div>
                    <div class="product-tabs">
                        <span class="active">Wine</span>
                        <span>Vodka</span>
                        <span>Whisky</span>
                        <span>Champagne</span>
                    </div>
                </div>

                <div class="row g-4">
                    @foreach ($products as $product)
                        <div class="col-md-6 col-xl-4">
                            <article class="product-card">
                                <div class="product-visual">
                                    @if ($loop->first)
                                        <span class="best-seller">Best seller</span>
                                    @endif
                                    <div class="product-bottle {{ $product['tone'] }}"></div>
                                </div>
                                <div class="product-info">
                                    <p class="product-category">{{ $product['category'] }}</p>
                                    <h3>{{ $product['name'] }}</h3>
                                    <p class="rating">★★★★★ <span>5 avis</span></p>
                                    <div class="product-meta">
                                        <strong>{{ $product['price'] }}</strong>
                                        <span class="stock-badge">En stock</span>
                                    </div>
                                </div>
                                <a href="#" class="product-action">Voir le produit</a>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="story-section">
            <div class="story-image"></div>
            <div class="story-content">
                <p class="section-kicker text-muted-kicker">Who we are</p>
                <h2>Best online <strong>liquor store</strong></h2>
                <h3>Marketplace premium pour boissons d'exception</h3>
                <p>
                    LA VIGNE construit une expérience de cave en ligne moderne pour proposer vins, whiskies, champagnes, liqueurs et coffrets premium avec livraison à domicile.
                </p>
                <a href="#livraison" class="btn btn-outline-gold">Learn more</a>
            </div>
        </section>

        <section id="livraison" class="section-pad benefits-section">
            <div class="container">
                <div class="section-heading">
                    <p class="section-kicker text-muted-kicker">Our benefits</p>
                    <h2>Pourquoi choisir <strong>LA VIGNE</strong></h2>
                </div>

                <div class="row g-4">
                    @foreach ($benefits as $benefit)
                        <div class="col-md-6 col-xl-3">
                            <article class="benefit-card">
                                <span class="benefit-icon">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3>{{ $benefit['title'] }}</h3>
                                <p>{{ $benefit['description'] }}</p>
                            </article>
                        </div>
                    @endforeach
                </div>

                <p class="delivery-note">
                    Livraison à domicile, paiement à la commande ou à la livraison. Paiement Mobile Money prévu : Orange Money, M-Pesa, Airtel Money, Afri Money.
                </p>
            </div>
        </section>

        <section class="brand-strip" aria-label="Marques premium">
            <span>Moët & Chandon</span>
            <span>Jack Daniel's</span>
            <span>Johnnie Walker</span>
            <span>Veuve Clicquot</span>
            <span>Baileys</span>
            <span>Château Margaux</span>
        </section>
    </main>

    <footer id="contact" class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3">
                    <a class="footer-brand" href="{{ route('home') }}" aria-label="Accueil LA VIGNE">
                        <img src="{{ asset('images/logo-lavigne.png') }}" alt="LA VIGNE - Vins & Whiskys">
                    </a>
                </div>
                <div class="col-6 col-lg-3">
                    <h2 class="footer-title">Customer</h2>
                    <ul class="footer-links">
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Track My Order</a></li>
                        <li><a href="#">Return Policy</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h2 class="footer-title">Quick links</h2>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Accueil</a></li>
                        <li><a href="#produits">Produits</a></li>
                        <li><a href="#promotions">Promotions</a></li>
                        <li><a href="#livraison">Livraison</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h2 class="footer-title">Contact</h2>
                    <p>Kinshasa, RDC</p>
                    <p>+243 000 000 000</p>
                    <p>contact@lavigne.example</p>
                </div>
            </div>
            <div class="footer-contact-row">
                <strong>La vente d'alcool est interdite aux mineurs.</strong>
                <span>À consommer avec modération.</span>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} LA VIGNE. Tous droits reserves.</span>
                <span>Orange Money · M-Pesa · Airtel Money · Afri Money</span>
            </div>
        </div>
    </footer>
@endsection
