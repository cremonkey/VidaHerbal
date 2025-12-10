@extends('layouts.app')

@section('title', 'About Us')
@section('meta_description', 'Learn about VIDA HERBAL\'s journey from a family-owned farm in Fayoum to a global herbs exporter. 20+ years of sustainable farming and quality excellence.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-green-900 to-green-800 text-white py-20">
  <div class="container text-center">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">About VIDA HERBAL</h1>
    <p class="text-xl text-gray-200">Family heritage, sustainable practices, and global excellence</p>
  </div>
</section>

<!-- Company Story -->
<section class="py-16">
  <div class="container">
    <div class="max-w-4xl mx-auto text-center mb-12">
      <h2 class="text-3xl md:text-4xl font-bold text-green-900 mb-6">Our Story</h2>
      <p class="text-lg text-gray-700 leading-relaxed">
        Founded in 2000, VIDA HERBAL began as a family-owned farm in the fertile lands of Fayoum, Egypt.
        What started with a passion for cultivating premium herbs has grown into a global export business,
        serving over 50 countries with the finest Egyptian herbs, seeds, and spices. Our commitment to quality,
        sustainability, and customer satisfaction has remained unwavering throughout our journey.
      </p>
    </div>
  </div>
</section>

<!-- Timeline Section -->
<section class="py-16 bg-gray-50">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Our Journey</h2>
      <p class="section-subtitle">From humble beginnings to global excellence</p>
    </div>

    <div class="max-w-4xl mx-auto">
      <div class="space-y-8">
        <!-- Timeline Item 1 -->
        <div class="flex gap-6 items-start slide-up">
          <div class="flex-shrink-0 w-20 h-20 bg-yellow-400 rounded-full flex items-center justify-center text-green-900 font-bold text-xl">2000</div>
          <div class="flex-1 bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-bold text-green-900 mb-2">Family Start</h3>
            <p class="text-gray-600">Established as a family-owned farm in Fayoum, cultivating traditional Egyptian herbs with passion and dedication.</p>
          </div>
        </div>

        <!-- Timeline Item 2 -->
        <div class="flex gap-6 items-start slide-up">
          <div class="flex-shrink-0 w-20 h-20 bg-yellow-400 rounded-full flex items-center justify-center text-green-900 font-bold text-xl">2005</div>
          <div class="flex-1 bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-bold text-green-900 mb-2">Farm Expansion</h3>
            <p class="text-gray-600">Expanded operations to over 100 hectares, implementing sustainable farming practices and modern cultivation techniques.</p>
          </div>
        </div>

        <!-- Timeline Item 3 -->
        <div class="flex gap-6 items-start slide-up">
          <div class="flex-shrink-0 w-20 h-20 bg-yellow-400 rounded-full flex items-center justify-center text-green-900 font-bold text-xl">2010</div>
          <div class="flex-1 bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-bold text-green-900 mb-2">First International Export</h3>
            <p class="text-gray-600">Began exporting to European markets, obtaining ISO 22000 certification for food safety management.</p>
          </div>
        </div>

        <!-- Timeline Item 4 -->
        <div class="flex gap-6 items-start slide-up">
          <div class="flex-shrink-0 w-20 h-20 bg-yellow-400 rounded-full flex items-center justify-center text-green-900 font-bold text-xl">2015</div>
          <div class="flex-1 bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-bold text-green-900 mb-2">Organic Certification</h3>
            <p class="text-gray-600">Achieved Organic EU certification, confirming our commitment to chemical-free, sustainable agriculture.</p>
          </div>
        </div>

        <!-- Timeline Item 5 -->
        <div class="flex gap-6 items-start slide-up">
          <div class="flex-shrink-0 w-20 h-20 bg-yellow-400 rounded-full flex items-center justify-center text-green-900 font-bold text-xl">2020</div>
          <div class="flex-1 bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-bold text-green-900 mb-2">Global Reach</h3>
            <p class="text-gray-600">Serving 50+ countries worldwide with a diverse product range and state-of-the-art processing facilities.</p>
          </div>
        </div>

        <!-- Timeline Item 6 -->
        <div class="flex gap-6 items-start slide-up">
          <div class="flex-shrink-0 w-20 h-20 bg-yellow-400 rounded-full flex items-center justify-center text-green-900 font-bold text-xl">2025</div>
          <div class="flex-1 bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-bold text-green-900 mb-2">Continuing Excellence</h3>
            <p class="text-gray-600">Leading the industry with innovation, sustainability, and unwavering commitment to quality and customer satisfaction.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Process Infographic -->
<section class="py-16">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Our Process</h2>
      <p class="section-subtitle">From cultivation to export - ensuring excellence at every step</p>
    </div>

    <div class="grid md:grid-cols-3 lg:grid-cols-6 gap-6">
      <div class="text-center slide-up">
        <div class="w-24 h-24 bg-green-900 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl">🌱</div>
        <h3 class="font-bold text-green-900 mb-2">1. Cultivation</h3>
        <p class="text-sm text-gray-600">Organic farming in Fayoum's fertile soil</p>
      </div>

      <div class="text-center slide-up">
        <div class="w-24 h-24 bg-green-900 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl">☀️</div>
        <h3 class="font-bold text-green-900 mb-2">2. Drying</h3>
        <p class="text-sm text-gray-600">Sun-drying or controlled machine drying</p>
      </div>

      <div class="text-center slide-up">
        <div class="w-24 h-24 bg-green-900 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl">🔬</div>
        <h3 class="font-bold text-green-900 mb-2">3. Lab Testing</h3>
        <p class="text-sm text-gray-600">Rigorous quality and purity analysis</p>
      </div>

      <div class="text-center slide-up">
        <div class="w-24 h-24 bg-green-900 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl">✅</div>
        <h3 class="font-bold text-green-900 mb-2">4. Quality Control</h3>
        <p class="text-sm text-gray-600">Certification and compliance checks</p>
      </div>

      <div class="text-center slide-up">
        <div class="w-24 h-24 bg-green-900 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl">📦</div>
        <h3 class="font-bold text-green-900 mb-2">5. Packaging</h3>
        <p class="text-sm text-gray-600">Food-grade materials, customizable</p>
      </div>

      <div class="text-center slide-up">
        <div class="w-24 h-24 bg-green-900 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl">🚢</div>
        <h3 class="font-bold text-green-900 mb-2">6. Export</h3>
        <p class="text-sm text-gray-600">Global shipping FOB/CIF</p>
      </div>
    </div>
  </div>
</section>

<!-- Certifications -->
<section class="py-16 bg-gray-50">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Our Certifications</h2>
      <p class="section-subtitle">Committed to the highest international standards</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
      <div class="bg-white p-8 rounded-lg shadow-lg text-center slide-up">
        <div class="text-6xl mb-4">🏆</div>
        <h3 class="text-xl font-bold text-green-900 mb-2">ISO 22000</h3>
        <p class="text-gray-600">Food Safety Management System</p>
      </div>

      <div class="bg-white p-8 rounded-lg shadow-lg text-center slide-up">
        <div class="text-6xl mb-4">🌿</div>
        <h3 class="text-xl font-bold text-green-900 mb-2">Organic EU</h3>
        <p class="text-gray-600">European Organic Certification</p>
      </div>

      <div class="bg-white p-8 rounded-lg shadow-lg text-center slide-up">
        <div class="text-6xl mb-4">✅</div>
        <h3 class="text-xl font-bold text-green-900 mb-2">HACCP</h3>
        <p class="text-gray-600">Hazard Analysis Critical Control Points</p>
      </div>

      <div class="bg-white p-8 rounded-lg shadow-lg text-center slide-up">
        <div class="text-6xl mb-4">🔒</div>
        <h3 class="text-xl font-bold text-green-900 mb-2">GMP</h3>
        <p class="text-gray-600">Good Manufacturing Practices</p>
      </div>
    </div>
  </div>
</section>

<!-- Sustainable Practices -->
<section class="py-16">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Sustainable Practices</h2>
      <p class="section-subtitle">Caring for the earth while producing the finest herbs</p>
    </div>

    <div class="grid md:grid-cols-3 gap-8">
      <div class="card">
        <div class="card-content">
          <div class="text-5xl mb-4">♻️</div>
          <h3 class="card-title">Zero-Waste Philosophy</h3>
          <p class="card-text">We minimize waste through composting, recycling, and responsible resource management throughout our operations.</p>
        </div>
      </div>

      <div class="card">
        <div class="card-content">
          <div class="text-5xl mb-4">🚫</div>
          <h3 class="card-title">No Pesticides</h3>
          <p class="card-text">100% organic farming with natural pest control methods, ensuring pure products and healthy soil.</p>
        </div>
      </div>

      <div class="card">
        <div class="card-content">
          <div class="text-5xl mb-4">💧</div>
          <h3 class="card-title">Water Conservation</h3>
          <p class="card-text">Efficient irrigation systems and rainwater harvesting to preserve our most precious resource.</p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
