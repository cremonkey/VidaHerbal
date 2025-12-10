@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-green-900 to-green-800 text-white overflow-hidden" style="min-height: 600px;">
  <div class="absolute inset-0 opacity-20">
    <div class="w-full h-full bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1595624871930-6e1c4f4a42e0?w=1920&q=80');"></div>
  </div>
  
  <div class="container relative z-10 py-20">
    <div class="max-w-3xl mx-auto text-center">
      <div class="badge mb-4 bg-yellow-400 text-green-900">Certified Organic Exporter</div>
      <h1 class="text-5xl md:text-6xl font-bold mb-6 text-white slide-up">
        Premium Egyptian Herbs, Seeds & Spices
      </h1>
      <p class="text-xl md:text-2xl mb-8 text-gray-200 slide-up" style="animation-delay: 0.1s;">
        Pure, Natural, Exported Worldwide
      </p>
      <div class="flex gap-4 justify-center flex-wrap slide-up" style="animation-delay: 0.2s;">
        <a href="#quote-form" class="btn btn-primary text-lg">Request Quote</a>
        <a href="{{ route('products.index') }}" class="btn btn-outline text-white border-white hover:bg-white hover:text-green-900 text-lg">View Products</a>
      </div>
    </div>
  </div>
  
  <!-- Decorative Wave -->
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="white"/>
    </svg>
  </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-gray-50">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item slide-up">
        <div class="stat-number">{{ $stats['company_established'] ?? '20+' }}</div>
        <div class="stat-label">Years of Excellence</div>
      </div>
      <div class="stat-item slide-up">
        <div class="stat-number">{{ $stats['stats_products_variety'] ?? '150+' }}</div>
        <div class="stat-label">Products</div>
      </div>
      <div class="stat-item slide-up">
        <div class="stat-number">{{ $stats['stats_countries_served'] ?? '45+' }}</div>
        <div class="stat-label">Countries Served</div>
      </div>
      <div class="stat-item slide-up">
        <div class="stat-number">{{ $stats['stats_happy_clients'] ?? '200+' }}</div>
        <div class="stat-label">Happy Clients</div>
      </div>
    </div>
  </div>
</section>

<!-- Featured Products Section -->
<section class="py-16">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Featured Products</h2>
      <p class="section-subtitle">Discover our premium selection of Egyptian herbs, seeds, and spices</p>
    </div>
    
    <div class="product-grid">
      @forelse($featuredProducts as $product)
      <div class="card">
        @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="card-img" loading="lazy">
        @else
        <img src="https://images.unsplash.com/photo-1594498257673-9f36b767286c?w=600&q=80" alt="{{ $product->name }}" class="card-img" loading="lazy">
        @endif
        <div class="card-content">
          <span class="badge">{{ $product->category->name ?? 'Product' }}</span>
          <h3 class="card-title">{{ $product->name }}</h3>
          <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
          <ul class="text-sm text-gray-600 mb-4 space-y-1">
            @if($product->purity_percentage)
            <li>✓ Purity: {{ $product->purity_percentage }}%</li>
            @endif
            @if($product->moisture_percentage)
            <li>✓ Moisture: {{ $product->moisture_percentage }}% max</li>
            @endif
            @if($product->moq_kg)
            <li>✓ MOQ: {{ $product->moq_kg }}kg</li>
            @endif
          </ul>
          <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary w-full">View Details</a>
        </div>
      </div>
      @empty
      <p class="col-span-full text-center text-gray-500">No featured products available yet.</p>
      @endforelse
    </div>

    <div class="text-center mt-12">
      <a href="{{ route('products.index') }}" class="btn btn-secondary text-lg">View All Products</a>
    </div>
  </div>
</section>

<!-- Trust Signals Section -->
<section class="py-16 bg-gray-50">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Certified Quality</h2>
      <p class="section-subtitle">Trusted by leading companies worldwide</p>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 items-center">
      <div class="flex flex-col items-center p-6 bg-white rounded-lg shadow-md slide-up">
        <div class="text-4xl mb-2">🏆</div>
        <p class="font-semibold text-green-900">ISO 22000</p>
        <p class="text-sm text-gray-600">Certified</p>
      </div>
      <div class="flex flex-col items-center p-6 bg-white rounded-lg shadow-md slide-up">
        <div class="text-4xl mb-2">🌿</div>
        <p class="font-semibold text-green-900">Organic EU</p>
        <p class="text-sm text-gray-600">Certified</p>
      </div>
      <div class="flex flex-col items-center p-6 bg-white rounded-lg shadow-md slide-up">
        <div class="text-4xl mb-2">✅</div>
        <p class="font-semibold text-green-900">HACCP</p>
        <p class="text-sm text-gray-600">Compliant</p>
      </div>
      <div class="flex flex-col items-center p-6 bg-white rounded-lg shadow-md slide-up">
        <div class="text-4xl mb-2">🔬</div>
        <p class="font-semibold text-green-900">Lab Tested</p>
        <p class="text-sm text-gray-600">Quality Assured</p>
      </div>
    </div>
  </div>
</section>

<!-- Latest Blog Posts Section -->
<section class="py-16">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Latest from Our Blog</h2>
      <p class="section-subtitle">Insights, news, and updates from the world of Egyptian herbs</p>
    </div>
    
    <div class="grid md:grid-cols-4 gap-8">
      @forelse($latestPosts as $post)
      <article class="card">
        @if($post->featured_image)
        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="card-img">
        @else
        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=600&q=80" alt="{{ $post->title }}" class="card-img">
        @endif
        <div class="card-content">
          <span class="badge">{{ $post->category }}</span>
          <h3 class="card-title text-lg">{{ Str::limit($post->title, 50) }}</h3>
          <p class="card-text text-sm">{{ Str::limit($post->excerpt, 80) }}</p>
          <div class="text-xs text-gray-500 mb-4">{{ $post->published_at->format('M d, Y') }}</div>
          <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-outline w-full">Read More</a>
        </div>
      </article>
      @empty
      <p class="col-span-full text-center text-gray-500">No blog posts available yet.</p>
      @endforelse
    </div>

    <div class="text-center mt-12">
      <a href="{{ route('blog.index') }}" class="btn btn-secondary text-lg">View All Posts</a>
    </div>
  </div>
</section>

<!-- Quote Request Section -->
<section id="quote-form" class="py-16">
  <div class="container">
    <div class="max-w-2xl mx-auto">
      <div class="section-header">
        <h2 class="section-title">Request a Quote</h2>
        <p class="section-subtitle">Get in touch with us for bulk orders and custom requirements</p>
      </div>
      
      <form class="bg-white p-8 rounded-xl shadow-lg" action="{{ route('quote.store') }}" method="POST">
        @csrf
        <div class="grid md:grid-cols-2 gap-6">
          <div class="form-group">
            <label class="form-label">Full Name *</label>
            <input type="text" class="form-input" name="name" required placeholder="John Doe" value="{{ old('name') }}">
            @error('name')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
          </div>
          
          <div class="form-group">
            <label class="form-label">Email Address *</label>
            <input type="email" class="form-input" name="email" required placeholder="john@example.com" value="{{ old('email') }}">
            @error('email')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
          </div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
          <div class="form-group">
            <label class="form-label">Company Name</label>
            <input type="text" class="form-input" name="company" placeholder="Your Company" value="{{ old('company') }}">
          </div>
          
          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input type="tel" class="form-input" name="phone" placeholder="+1 (555) 000-0000" value="{{ old('phone') }}">
          </div>
        </div>
        
        <div class="form-group">
          <label class="form-label">Product of Interest *</label>
          <input type="text" class="form-input" name="product_interest" required placeholder="Enter product name" value="{{ old('product_interest') }}">
          @error('product_interest')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
        </div>
        
        <div class="form-group">
          <label class="form-label">Message *</label>
          <textarea class="form-textarea" name="message" required placeholder="Please provide details about your requirements, quantity needed, and any specific questions...">{{ old('message') }}</textarea>
          @error('message')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
        </div>
        
        <button type="submit" class="btn btn-primary w-full text-lg">Submit Request</button>
      </form>
    </div>
  </div>
</section>
@endsection
