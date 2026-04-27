@extends('layouts.admin-auth')

@section('title', __('site.meta.admin_title'))

@section('content')
    <main class="admin-login-shell">
        <section class="admin-login-panel" aria-label="{{ __('site.admin.aria') }}">
            <aside class="admin-login-intro">
                <a href="{{ route('home') }}" class="admin-brand admin-brand-light" aria-label="Accueil LA VIGNE">
                    <img src="{{ asset('images/logo-lavigne.png') }}" alt="LA VIGNE - Vins & Whiskys">
                </a>

                <div class="admin-intro-content">
                    <p class="admin-eyebrow">{{ __('site.admin.eyebrow') }}</p>
                    <h1>{{ __('site.admin.management_title') }}</h1>
                    <p>{{ __('site.admin.intro') }}</p>
                </div>

                <div class="admin-intro-grid">
                    <div>
                        <span>01</span>
                        <strong>{{ __('site.admin.catalog') }}</strong>
                    </div>
                    <div>
                        <span>02</span>
                        <strong>{{ __('site.admin.orders') }}</strong>
                    </div>
                    <div>
                        <span>03</span>
                        <strong>{{ __('site.admin.delivery') }}</strong>
                    </div>
                </div>
            </aside>

            <div class="admin-login-card">
                <div class="auth-language-switch" aria-label="{{ __('site.language.label') }}">
                    <a href="{{ route('language.switch', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'active' : '' }}">{{ __('site.language.fr') }}</a>
                    <a href="{{ route('language.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">{{ __('site.language.en') }}</a>
                </div>

                <div class="admin-form-heading">
                    <span class="admin-form-badge">{{ __('site.admin.badge') }}</span>
                    <h2>{{ __('site.admin.login_title') }}</h2>
                    <p>{{ __('site.admin.login_subtitle') }}</p>
                </div>

                <form action="#" method="get" class="admin-login-form">
                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('site.admin.email') }}</label>
                        <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="admin@lavigne.com" autocomplete="email">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('site.admin.password') }}</label>
                        <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="{{ __('site.admin.password_placeholder') }}" autocomplete="current-password">
                    </div>

                    <div class="admin-form-options">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                            <label class="form-check-label" for="remember">{{ __('site.admin.remember') }}</label>
                        </div>
                        <a href="#" class="admin-link">{{ __('site.admin.forgot_password') }}</a>
                    </div>

                    <button type="submit" class="btn btn-gold btn-lg w-100">{{ __('site.admin.submit') }}</button>
                </form>

                <div class="admin-security-note">
                    <span></span>
                    <p>{{ __('site.admin.security_note') }}</p>
                </div>
            </div>
        </section>
    </main>
@endsection
