<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="@yield('meta_description', 'VIDA HERBAL - Premium Egyptian Herbs, Seeds & Spices Exporter. Pure, Natural, Exported Worldwide. ISO 22000 Certified.')">
  <meta name="keywords" content="Egyptian herbs exporter, bulk medicinal herbs, chamomile, peppermint, organic herbs, herbal spices, Fayoum farms">
  <meta property="og:title" content="@yield('title', 'VIDA HERBAL - Premium Egyptian Herbs Exporter')">
  <meta property="og:description" content="@yield('meta_description', 'Premium Egyptian Herbs, Seeds & Spices – Pure, Natural, Exported Worldwide')">
  <meta property="og:type" content="website">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'VIDA HERBAL') - Premium Egyptian Herbs Exporter</title>
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  
  <!-- GSAP -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
  
  @stack('styles')
</head>
<body>
  
  <!-- Header -->
  <header class="header">
    <div class="container">
      <nav class="navbar">
        <a href="{{ route('home') }}" class="logo"><img src="{{ asset('images/logo.png') }}" class="w-24" alt="VIDA HERBAL Logo"></a>
        
        <ul class="nav-menu">
          <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
          <li><a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">Products</a></li>
          <li><a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
          <li><a href="{{ route('quality') }}" class="nav-link {{ request()->routeIs('quality') ? 'active' : '' }}">Quality</a></li>
          <li><a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}">Services</a></li>
          <li><a href="{{ route('blog.index') }}" class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a></li>
          <li><a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
        </ul>
        
        <div class="hamburger">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  @yield('content')

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-content">
        <!-- Company Info -->
        <div class="footer-section">
          <h3>VIDA HERBAL</h3>
          <p>Premium Egyptian herbs, seeds, and spices exporter. Serving the world with quality and excellence since {{ $settings['company_established'] ?? '2000' }}.</p>
          <div class="social-links">
            @if(isset($settings['facebook_url']))
            <a href="{{ $settings['facebook_url'] }}" aria-label="Facebook" target="_blank">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
            @endif
            @if(isset($settings['linkedin_url']))
            <a href="{{ $settings['linkedin_url'] }}" aria-label="LinkedIn" target="_blank">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
            </a>
            @endif
            @if(isset($settings['instagram_url']))
            <a href="{{ $settings['instagram_url'] }}" aria-label="Instagram" target="_blank">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            </a>
            @endif
          </div>
        </div>
        
        <!-- Quick Links -->
        <div class="footer-section">
          <h3>Quick Links</h3>
          <ul class="footer-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('products.index') }}">Products</a></li>
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('quality') }}">Quality</a></li>
            <li><a href="{{ route('services') }}">Services</a></li>
            <li><a href="{{ route('blog.index') }}">Blog</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
          </ul>
        </div>
        
        <!-- Contact Info -->
        <div class="footer-section">
          <h3>Contact Us</h3>
          <p>{{ $settings['office_address'] ?? 'Fayoum, Egypt' }}</p>
          <p>Phone: {{ $settings['contact_phone'] ?? '+20 123 456 7890' }}</p>
          <p>Email: {{ $settings['contact_email'] ?? 'info@vidaherbal-eg.com' }}</p>
          @if(isset($settings['contact_whatsapp']))
          <p>WhatsApp: {{ $settings['contact_whatsapp'] }}</p>
          @endif
        </div>
        
        <!-- Newsletter -->
        <div class="footer-section">
          <h3>Newsletter</h3>
          <p>Subscribe to receive updates on our latest products and offers.</p>
          <form class="newsletter-form" action="{{ route('newsletter.subscribe') }}" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Your email" required>
            <button type="submit">Subscribe</button>
          </form>
          @if(session('newsletter_success'))
            <p class="text-green-600 text-sm mt-2">{{ session('newsletter_success') }}</p>
          @endif
        </div>
      </div>
      
      <div class="footer-bottom">
        <p>&copy; {{ date('Y') }} VIDA HERBAL. All rights reserved. Premium Egyptian Herbs Exporter.</p>
      </div>
    </div>
  </footer>

  <!-- Flash Messages -->
  @if(session('success'))
  <div class="fixed bottom-4 right-4 bg-green-600 text-white px-6 py-4 rounded-lg shadow-lg z-50" id="flash-message">
    {{ session('success') }}
  </div>
  <script>
    setTimeout(() => document.getElementById('flash-message')?.remove(), 5000);
  </script>
  @endif

  @if(session('error'))
  <div class="fixed bottom-4 right-4 bg-red-600 text-white px-6 py-4 rounded-lg shadow-lg z-50" id="flash-message">
    {{ session('error') }}
  </div>
  <script>
    setTimeout(() => document.getElementById('flash-message')?.remove(), 5000);
  </script>
  @endif

  <!-- Custom JavaScript -->
  <script src="{{ asset('js/main.js') }}"></script>
  
  @stack('scripts')
</body>
</html>
