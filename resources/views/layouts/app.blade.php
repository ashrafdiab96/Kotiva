@php
    /*
     | KOTIVA shared layout.
     |
     | The previous agency kept the header, mobile overlay and footer duplicated
     | across 36 static files, guarded by scripts/check-global-consistency.js.
     | This file replaces both: the markup is emitted once, so the blocks cannot
     | drift, and the consistency gate that policed the drift is retired.
     |
     | The markup below is the legacy markup verbatim, with two deliberate changes:
     |   1. hrefs/srcs go through route()/asset() — ingredients.html was the only
     |      page using root-absolute paths; routing normalises that divergence.
     |   2. .footer-social carries aria-label, not aria-hidden="true". index.html
     |      was the lone page using aria-hidden, which contradicted the
     //      role="img"+aria-label marks inside it. See docs/DECISIONS.md.
     */
    $v = config('app.asset_version');
@endphp
<!DOCTYPE html>
{{-- has-announcement retunes --nav-h so every existing calc(var(--nav-h) + …)
     offset in kotiva.css accounts for the bar without those rules changing. --}}
<html lang="en" data-theme="ritual"@if (! empty($announcementText ?? null)) class="has-announcement"@endif>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  @yield('meta')
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/favicon.svg') }}?v={{ $v }}">
  <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('assets/favicon-48.png') }}?v={{ $v }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/apple-touch-icon.png') }}?v={{ $v }}">
  <link rel="preload" href="{{ asset('fonts/FuturaNowVar-Roman.woff2') }}?v={{ $v }}" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="{{ asset('fonts/Montserrat-VariableFont_wght_25.woff2') }}?v={{ $v }}" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="{{ asset('css/kotiva.css') }}?v={{ $v }}" />
  {{-- E-commerce surfaces only (sort control, stock states, cart, mini-cart,
       checkout). Loaded after kotiva.css so it extends rather than overrides,
       and it introduces no new colour or type values of its own. --}}
  <link rel="stylesheet" href="{{ asset('css/shop.css') }}?v={{ $v }}" />
  @stack('styles')
</head>
<body>
<!-- ═══════════════════════════════════════
     NAVIGATION
═══════════════════════════════════════ -->
<a class="skip-link" href="#main-content">Skip to content</a>
@if (! empty($announcementText ?? null))
  {{-- Above the nav (§7.6). After the skip link, which must stay the first
       focusable element on the page. role="status" rather than "alert": this
       is standing information, not something that just happened, so it should
       not interrupt a screen reader mid-sentence. --}}
  <div class="kotiva-announce" role="status">
    <p class="kotiva-announce-text">{{ $announcementText }}</p>
  </div>
@endif
<nav class="nav transparent" id="main-nav" role="navigation">
  <div class="nav-inner">
    <a class="nav-logo" href="{{ route('home') }}" aria-label="KOTIVA Home">
      <img class="logo-dark" src="{{ asset('assets/kotiva-logo.svg') }}?v={{ $v }}" alt="KOTIVA" height="28" />
      <img class="logo-light" src="{{ asset('assets/kotiva-logo-white.svg') }}?v={{ $v }}" alt="KOTIVA" height="28" style="display:none;" />
    </a>
    <div class="nav-links" role="list">
      <a class="nav-link" href="{{ route('home') }}" role="listitem">Home</a>
      <a class="nav-link" href="{{ Salla::storeUrl() }}" role="listitem">Shop</a>
      <a class="nav-link" href="{{ route('science') }}" role="listitem">Science</a>
      <a class="nav-link" href="{{ route('journal') }}" role="listitem">Journal</a>
      <a class="nav-link" href="{{ route('about') }}" role="listitem">About</a>
      <a class="nav-link" href="{{ route('contact') }}" role="listitem">Where to Buy</a>
    </div>
    <div class="nav-right">
      <a class="btn btn-gold btn-sm" href="{{ route('routine-finder') }}">Find My Routine</a>
      {{-- Cart control. The basket lives on the Salla store, so this is a
           plain link there — no drawer, no badge (this site holds no cart). --}}
      <a class="nav-cart" href="{{ Salla::cartUrl() }}" aria-label="Open cart">
        <span class="nav-cart-icon" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        </span>
      </a>
      <button class="nav-theme-btn" id="theme-toggle" aria-label="Switch to dark mode" title="Toggle light/dark">
        <span class="icon-moon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg></span>
        <span class="icon-sun" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg></span>
      </button>
      <button class="nav-hamburger" aria-label="Open menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>

<!-- Mobile Overlay -->
<div class="nav-overlay" role="dialog" aria-modal="true" aria-label="Navigation menu">
  <a class="nav-link" href="{{ route('home') }}">Home</a>
  <a class="nav-link" href="{{ Salla::storeUrl() }}">Shop</a>
  <a class="nav-link" href="{{ route('science') }}">Science</a>
  <a class="nav-link" href="{{ route('journal') }}">Journal</a>
  <a class="nav-link" href="{{ route('about') }}">About</a>
  <a class="nav-link" href="{{ route('contact') }}">Where to Buy</a>
  <a class="btn btn-gold" href="{{ route('routine-finder') }}">Find My Routine</a>
</div>

<main id="main-content"@hasSection('main_attrs') @yield('main_attrs')@endif>
@yield('content')
</main>

<!-- ═══════════════════════════════════════
     FOOTER — ritual
═══════════════════════════════════════ -->
<footer class="footer" data-theme="ritual" role="contentinfo">
  <div class="container">
    <div class="footer-main">
      <div>
        <a class="footer-brand-link" href="{{ route('home') }}" aria-label="KOTIVA — home"><img class="footer-brand-logo logo-dark" src="{{ asset('assets/kotiva-logo.svg') }}?v={{ $v }}" alt="" /></a>
        <p class="footer-tagline mt-16">Doctor-approved skincare. Perfected by science. Tailored for you.</p>
        <nav class="footer-social" aria-label="KOTIVA on social media">
          <a href="https://www.instagram.com/kotivaofficial/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.5" fill="currentColor"/></svg></a>
          <a href="https://www.tiktok.com/@kotivaofficial" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.16 8.16 0 004.77 1.52V6.75a4.85 4.85 0 01-1-.06z"/></svg></a>
          <a href="https://snapchat.com/t/My5LtrxB" target="_blank" rel="noopener noreferrer" aria-label="Snapchat"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.206.793c.99 0 4.347.276 5.93 3.821.529 1.193.403 3.219.299 4.847l-.003.06c-.012.18-.022.345-.03.51.075.045.203.09.401.09.3-.016.659-.12 1.033-.301.165-.088.344-.104.464-.104.182 0 .359.029.509.09.45.149.734.479.734.838.015.449-.39.839-1.213 1.168-.089.029-.209.075-.344.119-.45.135-1.139.36-1.333.81-.09.224-.061.524.12.868l.015.015c.06.136 1.526 3.475 4.791 4.014.255.044.435.27.42.509 0 .075-.015.149-.045.225-.24.569-1.273.988-3.146 1.271-.059.091-.12.375-.164.57-.029.179-.074.36-.134.553-.076.271-.27.405-.555.405h-.03c-.135 0-.313-.031-.538-.074-.36-.075-.765-.135-1.273-.135-.3 0-.599.015-.913.074-.6.104-1.123.464-1.723.884-.853.599-1.826 1.288-3.294 1.288-.06 0-.119-.015-.18-.015h-.149c-1.468 0-2.427-.675-3.279-1.288-.599-.42-1.107-.779-1.707-.884-.314-.045-.629-.074-.928-.074-.54 0-.958.089-1.272.149-.211.043-.391.074-.54.074-.374 0-.523-.224-.583-.42-.061-.192-.09-.389-.135-.567-.046-.181-.105-.494-.166-.57-1.918-.222-2.95-.642-3.189-1.226-.031-.063-.052-.15-.055-.225-.015-.243.165-.465.42-.509 3.264-.54 4.73-3.879 4.791-4.02l.016-.029c.18-.345.224-.645.119-.869-.195-.434-.884-.658-1.332-.809-.121-.029-.24-.074-.346-.119-1.107-.435-1.257-.93-1.197-1.273.09-.479.674-.793 1.168-.793.146 0 .27.029.383.074.42.194.789.3 1.104.3.234 0 .384-.06.465-.105l-.046-.569c-.098-1.626-.225-3.651.307-4.837C7.392 1.077 10.739.807 11.727.807l.419-.015h.06z"/></svg></a>
          <a href="https://www.facebook.com/share/1DzUjjvJPb/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg></a>
          <a href="https://x.com/kotivaofficial" target="_blank" rel="noopener noreferrer" aria-label="X"><svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
          <a href="https://www.youtube.com/@kotivaofficial" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg></a>
        </nav>
      </div>
      <div><div class="footer-col-title">Shop</div>
        <nav class="footer-links" aria-label="Shop links">
          <a href="{{ Salla::storeUrl() }}">All Products</a><a href="{{ Salla::listingUrl('face') }}">Face Care</a>
          <a href="{{ Salla::listingUrl('body') }}">Body Care</a><a href="{{ Salla::listingUrl('serums') }}">Serums</a>
          <a href="{{ Salla::listingUrl('spf') }}">SPF</a><a href="{{ Salla::listingUrl('hair') }}">Hair</a>
        </nav>
      </div>
      <div><div class="footer-col-title">Company</div>
        <nav class="footer-links" aria-label="Company links">
          <a href="{{ route('about') }}">About Kotiva</a><a href="{{ route('science') }}">Our Science</a><a href="{{ route('ingredients') }}">Ingredient Glossary</a>
          <a href="{{ route('routine-finder') }}">Routine Finder</a><a href="{{ route('journal') }}">Journal</a><a href="{{ route('home') }}#newsletter">Newsletter</a>
          <a href="{{ route('contact') }}">Contact Us</a><a href="{{ asset('assets/kotiva-company-profile.pdf') }}" target="_blank" rel="noopener">Company Profile (PDF)</a>
        </nav>
      </div>
      <div><div class="footer-col-title">Support</div>
        <nav class="footer-links" aria-label="Support links">
          <a href="{{ route('privacy-policy') }}">Privacy Policy</a><a href="{{ route('terms') }}">Terms of Use</a><a href="{{ route('returns') }}">Returns &amp; Refunds</a><a href="{{ route('contact') }}#faq">FAQ</a>
        </nav>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; 2026 KOTIVA&trade;, a brand of Vitakode LLC. All rights reserved.</span>
      <span>Doctor-approved skincare tailored for you.</span>
    </div>
  </div>
</footer>

@stack('pre_scripts')
<script src="{{ asset('js/layout.js') }}?v={{ $v }}"></script>
<script src="{{ asset('js/animations.js') }}?v={{ $v }}"></script>
@stack('scripts')
</body>
</html>
