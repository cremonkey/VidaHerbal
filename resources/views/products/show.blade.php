@extends('layouts.app')

@section('title', $product->name)
@section('meta_description', Str::limit($product->description, 155))

@section('content')
<!-- Product Detail Section -->
<section class="py-16">
  <div class="container">
    <div class="grid md:grid-cols-2 gap-8 mb-12">
      <!-- Product Image -->
      <div>
        @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full rounded-lg shadow-lg">
        @else
        <img src="https://images.unsplash.com/photo-1594498257673-9f36b767286c?w=800&q=80" alt="{{ $product->name }}" class="w-full rounded-lg shadow-lg">
        @endif
      </div>

      <!-- Product Info -->
      <div>
        <span class="badge mb-2">{{ $product->category->name ?? 'Product' }}</span>
        <h1 class="text-3xl font-bold text-green-900 mb-4">{{ $product->name }}</h1>
        <p class="text-gray-600 mb-6">{{ $product->description }}</p>

        <h3 class="text-xl font-semibold text-green-900 mb-3">Specifications:</h3>
        <div class="bg-gray-50 p-4 rounded-lg mb-6">
          <ul class="space-y-2">
            @if($product->purity_percentage)
            <li class="flex justify-between"><span class="font-semibold">Purity:</span> <span>{{ $product->purity_percentage }}%</span></li>
            @endif
            @if($product->moisture_percentage)
            <li class="flex justify-between"><span class="font-semibold">Moisture Content:</span> <span>{{ $product->moisture_percentage }}% max</span></li>
            @endif
            @if($product->moq_kg)
            <li class="flex justify-between"><span class="font-semibold">Minimum Order:</span> <span>{{ number_format($product->moq_kg) }}kg</span></li>
            @endif
            @if($product->origin)
            <li class="flex justify-between"><span class="font-semibold">Origin:</span> <span>{{ $product->origin }}</span></li>
            @endif
            @if($product->drying_method)
            <li class="flex justify-between"><span class="font-semibold">Drying Method:</span> <span>{{ $product->drying_method }}</span></li>
            @endif
            @if($product->packaging)
            <li class="flex justify-between"><span class="font-semibold">Packaging:</span> <span>{{ $product->packaging }}</span></li>
            @endif
          </ul>
        </div>

        <div class="flex gap-3 mb-6">
          <a href="{{ route('contact') }}" class="btn btn-primary flex-1">📧 Inquire Now</a>
          <a href="#quote-form" class="btn btn-secondary flex-1">Request Quote</a>
        </div>
      </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mt-16">
      <h2 class="section-title text-center mb-8">Related Products</h2>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @foreach($relatedProducts as $related)
        <div class="card">
          @if($related->image)
          <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="card-img">
          @else
          <img src="https://images.unsplash.com/photo-1594498257673-9f36b767286c?w=400&q=80" alt="{{ $related->name }}" class="card-img">
          @endif
          <div class="card-content">
            <h3 class="card-title">{{ $related->name }}</h3>
            <a href="{{ route('products.show', $related->slug) }}" class="btn btn-outline w-full mt-2">View Details</a>
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endif
  </div>
</section>

<!-- Quote Form Section -->
<section id="quote-form" class="py-16 bg-gray-50">
  <div class="container">
    <div class="max-w-2xl mx-auto">
      <div class="section-header">
        <h2 class="section-title">Request a Quote for {{ $product->name }}</h2>
        <p class="section-subtitle">Fill out the form below and we'll get back to you shortly</p>
      </div>
      
      <form class="bg-white p-8 rounded-xl shadow-lg" action="{{ route('quote.store') }}" method="POST">
        @csrf
        <input type="hidden" name="product_interest" value="{{ $product->name }}">
        
        <div class="grid md:grid-cols-2 gap-6">
          <div class="form-group">
            <label class="form-label">Full Name *</label>
            <input type="text" class="form-input" name="name" required value="{{ old('name') }}">
            @error('name')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
          </div>
          
          <div class="form-group">
            <label class="form-label">Email Address *</label>
            <input type="email" class="form-input" name="email" required value="{{ old('email') }}">
            @error('email')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
          </div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
          <div class="form-group">
            <label class="form-label">Company Name</label>
            <input type="text" class="form-input" name="company" value="{{ old('company') }}">
          </div>
          
          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input type="tel" class="form-input" name="phone" value="{{ old('phone') }}">
          </div>
        </div>
        
        <div class="form-group">
          <label class="form-label">Message *</label>
          <textarea class="form-textarea" name="message" required placeholder="Please provide details about quantity needed and any specific requirements...">{{ old('message') }}</textarea>
          @error('message')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
        </div>
        
        <button type="submit" class="btn btn-primary w-full text-lg">Submit Request</button>
      </form>
    </div>
  </div>
</section>
@endsection
