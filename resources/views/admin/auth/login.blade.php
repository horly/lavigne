@extends('layouts.admin-auth')

@section('title', 'LA VIGNE ADMIN - Connexion')

@section('content')
    <main class="admin-login-shell">
        <section class="admin-login-panel" aria-label="Connexion administrateur LA VIGNE">
            <aside class="admin-login-intro">
                <a href="{{ route('home') }}" class="admin-brand admin-brand-light" aria-label="Accueil LA VIGNE">
                    <img src="{{ asset('images/logo-lavigne.png') }}" alt="LA VIGNE - Vins & Whiskys">
                </a>

                <div class="admin-intro-content">
                    <p class="admin-eyebrow">Back-office premium</p>
                    <h1>Gestion LA VIGNE</h1>
                    <p>
                        Un espace reserve pour piloter les produits, les commandes, la livraison et les operations commerciales.
                    </p>
                </div>

                <div class="admin-intro-grid">
                    <div>
                        <span>01</span>
                        <strong>Catalogue</strong>
                    </div>
                    <div>
                        <span>02</span>
                        <strong>Commandes</strong>
                    </div>
                    <div>
                        <span>03</span>
                        <strong>Livraison</strong>
                    </div>
                </div>
            </aside>

            <div class="admin-login-card">
                <div class="admin-form-heading">
                    <span class="admin-form-badge">Admin</span>
                    <h2>Connexion Administrateur</h2>
                    <p>Connectez-vous pour acceder au tableau de bord LA VIGNE.</p>
                </div>

                <form action="#" method="post" class="admin-login-form">
                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse email</label>
                        <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="admin@lavigne.com" autocomplete="email">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Votre mot de passe" autocomplete="current-password">
                    </div>

                    <div class="admin-form-options">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Se souvenir de moi</label>
                        </div>
                        <a href="#" class="admin-link">Mot de passe oublie ?</a>
                    </div>

                    <button type="submit" class="btn btn-gold btn-lg w-100">Se connecter</button>
                </form>

                <div class="admin-security-note">
                    <span></span>
                    <p>Acces reserve aux administrateurs autorises. L'authentification reelle sera ajoutee dans une prochaine etape.</p>
                </div>
            </div>
        </section>
    </main>
@endsection
