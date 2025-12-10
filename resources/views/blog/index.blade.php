@extends('layouts.app')

@section('title', 'Blog')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-green-900 to-green-800 text-white py-20">
  <div class="container text-center">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">Our Blog</h1>
    <p class="text-xl text-gray-200">Insights, news, and updates from the world of Egyptian herbs</p>
  </div>
</section>

<!-- Blog Posts -->
<section class="py-16">
  <div class="container">
    <div class="grid md:grid-cols-3 gap-8">
      @forelse($posts as $post)
      <article class="card">
        @if($post->featured_image)
        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="card-img">
        @else
        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=600&q=80" alt="{{ $post->title }}" class="card-img">
        @endif
        <div class="card-content">
          <span class="badge">{{ $post->category }}</span>
          <h2 class="card-title">{{ $post->title }}</h2>
          <p class="card-text">{{ $post->excerpt }}</p>
          <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
            <span>{{ $post->published_at->format('M d, Y') }}</span>
          </div>
          <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-outline w-full">Read More</a>
        </div>
      </article>
      @empty
      <p class="col-span-full text-center text-gray-500">No blog posts available yet.</p>
      @endforelse
    </div>

    <!-- Pagination -->
    @if($posts->hasPages())
    <div class="mt-12">
      {{ $posts->links() }}
    </div>
    @endif
  </div>
</section>
@endsection
