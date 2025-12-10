@extends('layouts.app')

@section('title', 'Our Services')
@section('meta_description', 'V IDA HERBAL services - Custom blending, private label, FOB/CIF logistics, and flexible packaging options for bulk herb orders.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-green-900 to-green-800 text-white py-20">
  <div class="container text-center">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">Our Services</h1>
    <p class="text-xl text-gray-200">Comprehensive solutions for your herbal product needs</p>
  </div>
</section>

<!-- Main Services Section -->
<section class="py-16">
  <div class="container">
    <div class="grid md:grid-cols-2 gap-8">
      <!-- Service 1: Custom Blending -->
      <div class="card slide-up">
        <div class="p-8">
          <div class="w-20 h-20 bg-gradient-to-br from-green-900 to-green-700 rounded-2xl flex items-center justify-center text-5xl mb-6">🌿</div>
          <h2 class="text-2xl font-bold text-green-900 mb-4">Custom Blending</h2>
          <p class="text-gray-700 mb-6">
            Create your perfect herbal blend with our expert blending services. We work closely with you to develop custom formulations that meet your exact specifications, whether for teas, supplements, or culinary applications.
          </p>

          <h3 class="font-semibold text-green-900 mb-3">Benefits:</h3>
          <ul class="space-y-2 mb-6">
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">Expert consultation on herb combinations</span></li>
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">Laboratory testing for optimal ratios</span></li>
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">Batch consistency guaranteed</span></li>
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">Flexible order quantities</span></li>
          </ul>

          <a href="{{ route('contact') }}" class="btn btn-primary">Request Custom Blend</a>
        </div>
      </div>

      <!-- Service 2: Private Label -->
      <div class="card slide-up">
        <div class="p-8">
          <div class="w-20 h-20 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-2xl flex items-center justify-center text-5xl mb-6">🏷️</div>
          <h2 class="text-2xl font-bold text-green-900 mb-4">Private Label Solutions</h2>
          <p class="text-gray-700 mb-6">
            Launch your own branded herbal products with our comprehensive private label services. From product development to packaging design, we handle every step to bring your vision to market.
          </p>

          <h3 class="font-semibold text-green-900 mb-3">Benefits:</h3>
          <ul class="space-y-2 mb-6">
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">Complete branding and labeling support</span></li>
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">Custom packaging design</span></li>
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">Compliance with international regulations</span></li>
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">Low minimum order quantities</span></li>
          </ul>

          <a href="{{ route('contact') }}" class="btn btn-primary">Explore Private Label</a>
        </div>
      </div>

      <!-- Service 3: FOB/CIF Logistics -->
      <div class="card slide-up">
        <div class="p-8">
          <div class="w-20 h-20 bg-gradient-to-br from-green-900 to-green-700 rounded-2xl flex items-center justify-center text-5xl mb-6">🚢</div>
          <h2 class="text-2xl font-bold text-green-900 mb-4">Flexible Logistics</h2>
          <p class="text-gray-700 mb-6">
            Choose from FOB (Free On Board) or CIF (Cost, Insurance, and Freight) shipping options to suit your business needs. We handle all export documentation and customs clearance for hassle-free international shipping.
          </p>

          <h3 class="font-semibold text-green-900 mb-3">Benefits:</h3>
          <ul class="space-y-2 mb-6">
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">FOB and CIF shipping options</span></li>
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">Complete export documentation</span></li>
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">Competitive freight rates</span></li>
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">Shipping to 50+ countries</span></li>
          </ul>

          <a href="{{ route('contact') }}" class="btn btn-primary">Get Shipping Quote</a>
        </div>
      </div>

      <!-- Service 4: Packaging Options -->
      <div class="card slide-up">
        <div class="p-8">
          <div class="w-20 h-20 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-2xl flex items-center justify-center text-5xl mb-6">📦</div>
          <h2 class="text-2xl font-bold text-green-900 mb-4">Packaging Options</h2>
          <p class="text-gray-700 mb-6">
            From bulk wholesale packaging to retail-ready solutions, we offer a wide range of packaging options to meet your requirements. All materials are food-grade certified and designed to preserve product freshness.
          </p>

          <h3 class="font-semibold text-green-900 mb-3">Available Options:</h3>
          <ul class="space-y-2 mb-6">
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">25kg, 20kg, 10kg PP/Paper bags</span></li>
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">Custom retail sizes (50g - 1kg)</span></li>
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">Food-grade materials</span></li>
            <li class="flex items-start gap-2"><span class="text-yellow-500">✓</span><span class="text-gray-600">Custom labeling and branding</span></li>
          </ul>

          <a href="{{ route('contact') }}" class="btn btn-primary">Discuss Packaging</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Additional Services -->
<section class="py-16 bg-gray-50">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Additional Services</h2>
      <p class="section-subtitle">Going beyond to support your business</p>
    </div>

    <div class="grid md:grid-cols-3 gap-8">
      <div class="bg-white p-6 rounded-lg shadow-md slide-up">
        <div class="text-4xl mb-4">📋</div>
        <h3 class="text-xl font-bold text-green-900 mb-3">Quality Documentation</h3>
        <p class="text-gray-600">Complete COA, specifications sheets, and compliance certificates for every shipment.</p>
      </div>

      <div class="bg-white p-6 rounded-lg shadow-md slide-up">
        <div class="text-4xl mb-4">🧪</div>
        <h3 class="text-xl font-bold text-green-900 mb-3">Sample Testing</h3>
        <p class="text-gray-600">Request product samples for quality verification before placing large orders.</p>
      </div>

      <div class="bg-white p-6 rounded-lg shadow-md slide-up">
        <div class="text-4xl mb-4">💼</div>
        <h3 class="text-xl font-bold text-green-900 mb-3">Business Consulting</h3>
        <p class="text-gray-600">Expert guidance on market trends, product selection, and business development.</p>
      </div>

      <div class="bg-white p-6 rounded-lg shadow-md slide-up">
        <div class="text-4xl mb-4">🔄</div>
        <h3 class="text-xl font-bold text-green-900 mb-3">Flexible Payment</h3>
        <p class="text-gray-600">Multiple payment options including LC, TT, and trade credit for established clients.</p>
      </div>

      <div class="bg-white p-6 rounded-lg shadow-md slide-up">
        <div class="text-4xl mb-4">📞</div>
        <h3 class="text-xl font-bold text-green-900 mb-3">Dedicated Support</h3>
        <p class="text-gray-600">Personal account manager for orders, inquiries, and ongoing support.</p>
      </div>

      <div class="bg-white p-6 rounded-lg shadow-md slide-up">
        <div class="text-4xl mb-4">📈</div>
        <h3 class="text-xl font-bold text-green-900 mb-3">Market Intelligence</h3>
        <p class="text-gray-600">Regular updates on harvest seasons, pricing, and market developments.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-green-900 text-white">
  <div class="container">
    <div class="max-w-3xl mx-auto text-center">
      <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Start Your Project?</h2>
      <p class="text-xl text-gray-200 mb-8">
        Whether you need custom blending, private label services, or bulk orders, our team is ready to help you succeed. Contact us today to discuss your requirements.
      </p>
      <div class="flex gap-4 justify-center flex-wrap">
        <a href="{{ route('contact') }}" class="btn btn-primary text-lg">Get Started</a>
        <a href="{{ route('products.index') }}" class="btn btn-outline text-white border-white hover:bg-white hover:text-green-900 text-lg">View Products</a>
      </div>
    </div>
  </div>
</section>
@endsection
