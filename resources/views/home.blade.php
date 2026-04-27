@extends('layouts.public')

@section('title', __('site.meta.home_title'))

@section('content')
    <header class="site-header fixed-top">
        <nav class="navbar navbar-expand-xl navbar-dark">
            <div class="container-fluid site-nav px-3 px-lg-5">
                <a class="navbar-brand brand-mark" href="{{ route('home') }}" aria-label="Accueil LA VIGNE">
                    <img src="{{ asset('images/logo-lavigne.png') }}" alt="LA VIGNE - Vins & Whiskys">
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="{{ __('site.nav.categories') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse main-navigation" id="mainNavigation">
                    <ul class="navbar-nav primary-menu mb-2 mb-xl-0">
                        <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="#produits">{{ __('site.nav.products') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="#categories">{{ __('site.nav.categories') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="#promotions">{{ __('site.nav.promotions') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="#livraison">{{ __('site.nav.delivery') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="#contact">{{ __('site.nav.contact') }}</a></li>
                    </ul>

                    <div class="nav-actions">
                        <form class="nav-search" action="#" role="search">
                            <label class="visually-hidden" for="site-search">{{ __('site.nav.search_label') }}</label>
                            <input id="site-search" type="search" placeholder="{{ __('site.nav.search') }}" aria-label="{{ __('site.nav.search_label') }}">
                            <button type="submit" aria-label="{{ __('site.nav.search_submit') }}">
                                <span class="search-icon"></span>
                            </button>
                        </form>
                        <div class="language-switch" aria-label="{{ __('site.language.label') }}">
                            <a href="{{ route('language.switch', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'active' : '' }}">{{ __('site.language.fr') }}</a>
                            <a href="{{ route('language.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">{{ __('site.language.en') }}</a>
                        </div>
                        <span class="nav-divider"></span>
                        <a href="{{ route('admin.login') }}" class="admin-nav-link">{{ __('site.nav.admin') }}</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero-section">
            <div class="hero-content">
                <p class="section-kicker">{{ __('site.home.hero_kicker') }}</p>
                <h1 class="hero-title">{{ __('site.home.hero_title') }}</h1>
                <p class="hero-subtitle">{{ __('site.home.hero_subtitle') }}</p>
                <p class="hero-copy">{{ __('site.home.hero_copy') }}</p>
                <div class="d-flex flex-column flex-sm-row gap-3">
                    <a href="#produits" class="btn btn-light btn-lg">{{ __('site.home.catalog_button') }}</a>
                    <a href="#promotions" class="btn btn-outline-light btn-lg">{{ __('site.home.promotions_button') }}</a>
                </div>
            </div>

            <div class="hero-product" aria-label="{{ __('site.home.hero_product_label') }}">
                <div class="glass-shape"></div>
                <div class="hero-bottle">
                    <span class="bottle-neck"></span>
                    <span class="bottle-body"></span>
                    <span class="bottle-label">LA VIGNE</span>
                </div>
                <div class="hero-box">
                    <span>{{ __('site.home.selection') }}</span>
                    <strong>{{ __('site.home.premium') }}</strong>
                </div>
            </div>
        </section>

        <section id="promotions" class="deal-strip">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-4">
                        <p class="deal-kicker">{{ __('site.home.deal_kicker') }}</p>
                        <h2>{{ __('site.home.deal_title') }}</h2>
                    </div>
                    <div class="col-lg-5">
                        <div class="countdown">
                            <div><strong>29</strong><span>{{ __('site.home.days') }}</span></div>
                            <div><strong>23</strong><span>{{ __('site.home.hours') }}</span></div>
                            <div><strong>51</strong><span>{{ __('site.home.minutes') }}</span></div>
                            <div><strong>41</strong><span>{{ __('site.home.seconds') }}</span></div>
                        </div>
                    </div>
                    <div class="col-lg-3 text-lg-end">
                        <a href="#produits" class="btn btn-outline-gold">{{ __('site.home.explore_products') }}</a>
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
                        <p class="section-kicker text-muted-kicker">{{ __('site.home.special_items') }}</p>
                        <h2>{!! __('site.home.featured_products') !!}</h2>
                    </div>
                    <a href="#produits" class="view-link">{{ __('site.home.view_more') }}</a>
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
                            <span>{{ __('site.home.product_of_week') }}</span>
                            <h3>Jack Daniel's Old No.7</h3>
                            <p>{{ __('site.home.start_from') }} <strong>$99</strong></p>
                            <a href="#produits" class="btn btn-light">{{ __('site.home.shop_now') }}</a>
                        </article>
                    </div>
                    <div class="col-lg-4">
                        <div class="promo-stack">
                            <article class="promo-banner promo-red">
                                <span>{{ __('site.home.up_to_off') }}</span>
                                <h3>Scotch whisky</h3>
                                <a href="#produits" class="btn btn-light">{{ __('site.home.shop_now') }}</a>
                            </article>
                            <article class="promo-banner promo-purple">
                                <span>{{ __('site.home.only_week') }}</span>
                                <h3>{{ __('site.home.champagne_collection') }}</h3>
                                <a href="#produits" class="btn btn-light">{{ __('site.home.view_collection') }}</a>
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
                        <p class="section-kicker text-muted-kicker">{{ __('site.home.new_arrivals') }}</p>
                        <h2>{!! __('site.home.popular_products') !!}</h2>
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
                                        <span class="best-seller">{{ __('site.home.best_seller') }}</span>
                                    @endif
                                    <div class="product-bottle {{ $product['tone'] }}"></div>
                                </div>
                                <div class="product-info">
                                    <p class="product-category">{{ $product['category'] }}</p>
                                    <h3>{{ $product['name'] }}</h3>
                                    <p class="rating">★★★★★ <span>{{ __('site.home.reviews') }}</span></p>
                                    <div class="product-meta">
                                        <strong>{{ $product['price'] }}</strong>
                                        <span class="stock-badge">{{ __('site.home.in_stock') }}</span>
                                    </div>
                                </div>
                                <a href="#" class="product-action">{{ __('site.home.view_product') }}</a>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="story-section">
            <div class="story-image"></div>
            <div class="story-content">
                <p class="section-kicker text-muted-kicker">{{ __('site.home.who_we_are') }}</p>
                <h2>{{ __('site.home.best_store') }}</h2>
                <h3>{{ __('site.home.marketplace') }}</h3>
                <p>{{ __('site.home.story') }}</p>
                <a href="#livraison" class="btn btn-outline-gold">{{ __('site.home.learn_more') }}</a>
            </div>
        </section>

        <section id="livraison" class="section-pad benefits-section">
            <div class="container">
                <div class="section-heading">
                    <p class="section-kicker text-muted-kicker">{{ __('site.home.benefits_kicker') }}</p>
                    <h2>{{ __('site.home.why_choose') }}</h2>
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

                <p class="delivery-note">{{ __('site.home.delivery_note') }}</p>
            </div>
        </section>

        <section class="brand-strip" aria-label="{{ __('site.home.brands_label') }}">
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
                    <h2 class="footer-title">{{ __('site.footer.customer') }}</h2>
                    <ul class="footer-links">
                        <li><a href="#">{{ __('site.footer.help_center') }}</a></li>
                        <li><a href="#">{{ __('site.footer.track_order') }}</a></li>
                        <li><a href="#">{{ __('site.footer.return_policy') }}</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h2 class="footer-title">{{ __('site.footer.quick_links') }}</h2>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                        <li><a href="#produits">{{ __('site.nav.products') }}</a></li>
                        <li><a href="#promotions">{{ __('site.nav.promotions') }}</a></li>
                        <li><a href="#livraison">{{ __('site.nav.delivery') }}</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h2 class="footer-title">{{ __('site.footer.contact') }}</h2>
                    <p>{{ __('site.footer.address') }}</p>
                    <p>{{ __('site.footer.phone') }}</p>
                    <p>{{ __('site.footer.email') }}</p>
                </div>
            </div>
            <div class="footer-contact-row">
                <strong>{{ __('site.footer.minor_warning') }}</strong>
                <span>{{ __('site.footer.moderation') }}</span>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} LA VIGNE. {{ __('site.footer.copyright') }}</span>
                <span>{{ __('site.footer.payments') }}</span>
            </div>
        </div>
    </footer>
@endsection
