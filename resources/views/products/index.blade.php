@extends('layouts.app')

@section('title', 'Products')
@section('meta_description', 'Browse our premium Egyptian herbs, seeds, and spices. ISO certified quality with complete specifications.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-green-900 to-green-800 text-white py-20">
  <div class="container text-center">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">Our Products</h1>
    <p class="text-xl text-gray-200">Premium Egyptian herbs, seeds, and spices with complete specifications</p>
  </div>
</section>

<!-- Products Section -->
<section class="py-16">
  <div class="container">
    
    <!-- Filter Tabs -->
    <div class="filter-tabs" id="category-filter">
      <button class="filter-tab active" data-category="all">All Products</button>
      @foreach($categories as $category)
      <button class="filter-tab" data-category="{{ $category->slug }}">{{ $category->name }}</button>
      @endforeach
    </div>

    <!-- Product Grid -->
    <div class="product-grid" id="products-container">
      @forelse($products as $product)
      <div class="card product-card" data-category="{{ $product->category->slug ?? 'all' }}">
        @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="card-img">
        @else
        <img src="https://images.unsplash.com/photo-1594498257673-9f36b767286c?w=600&q=80" alt="{{ $product->name }}" class="card-img">
        @endif
        <div class="card-content">
          <span class="badge">{{ $product->category->name ?? 'Product' }}</span>
          <h3 class="card-title">{{ $product->name }}</h3>
          <p class="card-text">{{ Str::limit($product->description, 80) }}</p>
          <ul class="text-sm text-gray-600 mb-4 space-y-1">
            @if($product->purity_percentage)
            <li>✓ Purity: {{ $product->purity_percentage }}%</li>
            @endif
            @if($product->moisture_percentage)
            <li>✓ Moisture: {{ $product->moisture_percentage }}% max</li>
            @endif
            @if($product->moq_kg)
            <li>✓ MOQ: {{ number_format($product->moq_kg) }}kg</li>
            @endif
          </ul>
          <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary w-full">View Details</a>
        </div>
      </div>
      @empty
      <p class="col-span-full text-center text-gray-500">No products available yet.</p>
      @endforelse
    </div>
  </div>
</section>

@push('scripts')
<script>
// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
  // Simple category filter
  document.querySelectorAll('.filter-tab').forEach(tab => {
    tab.addEventListener('click', function() {
      // Update active tab
      document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
      this.classList.add('active');
      
      // Filter products
      const category = this.dataset.category;
      document.querySelectorAll('.product-card').forEach(card => {
        if (category === 'all' || card.dataset.category === category) {
          card.style.display = '';
        } else {
          card.style.display = 'none';
        }
      });
    });
  });
});
</script>
@endpush
@endsection
