@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', $post->excerpt)

@section('content')
<!-- Article Header -->
<section class="bg-gradient-to-r from-green-900 to-green-800 text-white py-16">
  <div class="container">
    <div class="max-w-3xl mx-auto text-center">
      <span class="badge bg-yellow-400 text-green-900 mb-4">{{ $post->category }}</span>
      <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $post->title }}</h1>
      <p class="text-xl text-gray-200">{{ $post->excerpt }}</p>
      <div class="text-gray-300 mt-4">{{ $post->published_at->format('F d, Y') }}</div>
    </div>
  </div>
</section>

<!-- Article Content -->
<section class="py-16">
  <div class="container">
    <div class="max-w-4xl mx-auto">
      @if($post->featured_image)
      <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full rounded-lg shadow-lg mb-8">
      @endif
      
      <div class="prose prose-lg max-w-none">
        {!! $post->content !!}
      </div>

      <!-- Social Share -->
      <div class="mt-12 pt-8 border-t">
        <h3 class="font-semibold text-green-900 mb-4">Share this article:</h3>
        <div class="flex gap-4">
          <a href="https://facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="btn btn-outline">Facebook</a>
          <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}" target="_blank" class="btn btn-outline">Twitter</a>
          <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->url()) }}" target="_blank" class="btn btn-outline">LinkedIn</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Related Posts -->
@if($relatedPosts->count() > 0)
<section class="py-16 bg-gray-50">
  <div class="container">
    <h2 class="section-title text-center mb-8">Related Articles</h2>
    <div class="grid md:grid-cols-3 gap-8">
      @foreach($relatedPosts as $related)
      <article class="card">
        @if($related->featured_image)
        <img src="{{ asset('storage/' . $related->featured_image) }}" alt="{{ $related->title }}" class="card-img">
        @else
        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400&q=80" alt="{{ $related->title }}" class="card-img">
        @endif
        <div class="card-content">
          <h3 class="card-title">{{ $related->title }}</h3>
          <p class="text-sm text-gray-500 mb-4">{{ $related->published_at->format('M d, Y') }}</p>
          <a href="{{ route('blog.show', $related->slug) }}" class="btn btn-outline w-full">Read More</a>
        </div>
      </article>
      @endforeach
    </div>
  </div>
</section>
@endif
@endsection
