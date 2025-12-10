@extends('layouts.app')

@section('title', 'Quality Assurance')
@section('meta_description', 'VIDA HERBAL\'s commitment to quality - 99% purity, lab testing, sun drying, zero pesticides.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-green-900 to-green-800 text-white py-20">
  <div class="container text-center">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">Quality Assurance</h1>
    <p class="text-xl text-gray-200">Uncompromising standards from farm to export</p>
  </div>
</section>

<!-- Quality Icons Section -->
<section class="py-16">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Our Quality Standards</h2>
      <p class="section-subtitle">Every product meets the highest international quality benchmarks</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
      <div class="text-center slide-up">
        <div class="w-32 h-32 bg-gradient-to-br from-green-900 to-green-700 rounded-2xl flex items-center justify-center mx-auto mb-4 text-6xl shadow-xl">🔬</div>
        <h3 class="text-xl font-bold text-green-900 mb-2">Lab Testing</h3>
        <p class="text-gray-600">Every batch undergoes rigorous laboratory analysis for purity, moisture content, and contaminants</p>
      </div>

      <div class="text-center slide-up">
        <div class="w-32 h-32 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-2xl flex items-center justify-center mx-auto mb-4 text-6xl shadow-xl">☀️</div>
        <h3 class="text-xl font-bold text-green-900 mb-2">Sun Drying</h3>
        <p class="text-gray-600">Traditional sun-drying methods preserve natural aromas and therapeutic properties</p>
      </div>

      <div class="text-center slide-up">
        <div class="w-32 h-32 bg-gradient-to-br from-green-900 to-green-700 rounded-2xl flex items-center justify-center mx-auto mb-4 text-6xl shadow-xl">🚫</div>
        <h3 class="text-xl font-bold text-green-900 mb-2">Zero Pesticides</h3>
        <p class="text-gray-600">100% organic farming with natural pest control - no harmful chemicals</p>
      </div>

      <div class="text-center slide-up">
        <div class="w-32 h-32 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-2xl flex items-center justify-center mx-auto mb-4 text-6xl shadow-xl">🌿</div>
        <h3 class="text-xl font-bold text-green-900 mb-2">Organic Farming</h3>
        <p class="text-gray-600">EU Organic certified cultivation practices ensuring pure, natural products</p>
      </div>
    </div>
  </div>
</section>

<!-- Comparison Table -->
<section class="py-16 bg-gray-50">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">VIDA vs Industry Standards</h2>
      <p class="section-subtitle">See how we exceed industry benchmarks</p>
    </div>

    <div class="max-w-4xl mx-auto">
      <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <table class="w-full">
          <thead class="bg-green-900 text-white">
            <tr>
              <th class="py-4 px-6 text-left">Quality Metric</th>
              <th class="py-4 px-6 text-center">VIDA HERBAL</th>
              <th class="py-4 px-6 text-center">Industry Standard</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="py-4 px-6 font-semibold">Product Purity</td>
              <td class="py-4 px-6 text-center">
                <span class="inline-block bg-yellow-400 text-green-900 font-bold px-4 py-2 rounded-full">99%</span>
              </td>
              <td class="py-4 px-6 text-center text-gray-600">95%</td>
            </tr>
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="py-4 px-6 font-semibold">Moisture Control</td>
              <td class="py-4 px-6 text-center">
                <span class="inline-block bg-yellow-400 text-green-900 font-bold px-4 py-2 rounded-full">8-12%</span>
              </td>
              <td class="py-4 px-6 text-center text-gray-600">10-15%</td>
            </tr>
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="py-4 px-6 font-semibold">Pesticide Residue</td>
              <td class="py-4 px-6 text-center">
                <span class="inline-block bg-yellow-400 text-green-900 font-bold px-4 py-2 rounded-full">0%</span>
              </td>
              <td class="py-4 px-6 text-center text-gray-600">< 0.01 ppm</td>
            </tr>
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="py-4 px-6 font-semibold">Heavy Metals</td>
              <td class="py-4 px-6 text-center">
                <span class="inline-block bg-yellow-400 text-green-900 font-bold px-4 py-2 rounded-full">Below Detection</span>
              </td>
              <td class="py-4 px-6 text-center text-gray-600">EU Limits</td>
            </tr>
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="py-4 px-6 font-semibold">Microbial Count</td>
              <td class="py-4 px-6 text-center">
                <span class="inline-block bg-yellow-400 text-green-900 font-bold px-4 py-2 rounded-full">< 10³ cfu/g</span>
              </td>
              <td class="py-4 px-6 text-center text-gray-600">< 10⁴ cfu/g</td>
            </tr>
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="py-4 px-6 font-semibold">Certifications</td>
              <td class="py-4 px-6 text-center">
                <span class="inline-block bg-yellow-400 text-green-900 font-bold px-4 py-2 rounded-full">ISO 22000 + Organic EU</span>
              </td>
              <td class="py-4 px-6 text-center text-gray-600">Varies</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<!-- Quality Control Process -->
<section class="py-16">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Our Quality Control Process</h2>
      <p class="section-subtitle">Multi-stage verification ensures excellence</p>
    </div>

    <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
      @for($i = 1; $i <= 6; $i++)
      <div class="bg-white p-8 rounded-xl shadow-lg slide-up">
        <div class="flex items-start gap-4">
          <div class="flex-shrink-0 w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center text-green-900 font-bold text-xl">{{ $i }}</div>
          <div>
            @if($i == 1)
            <h3 class="text-xl font-bold text-green-900 mb-2">Field Inspection</h3>
            <p class="text-gray-600">Regular monitoring during cultivation to ensure organic farming practices and optimal growth conditions.</p>
            @elseif($i == 2)
            <h3 class="text-xl font-bold text-green-900 mb-2">Harvest Quality Check</h3>
            <p class="text-gray-600">Visual inspection and sampling at harvest to verify maturity and quality specifications.</p>
            @elseif($i == 3)
            <h3 class="text-xl font-bold text-green-900 mb-2">Laboratory Analysis</h3>
            <p class="text-gray-600">Comprehensive testing for purity, moisture, contaminants, heavy metals, and microbial levels.</p>
            @elseif($i == 4)
            <h3 class="text-xl font-bold text-green-900 mb-2">Batch Certification</h3>
            <p class="text-gray-600">Certificate of Analysis (COA) issued for each batch with complete specifications and test results.</p>
            @elseif($i == 5)
            <h3 class="text-xl font-bold text-green-900 mb-2">Packaging Verification</h3>
            <p class="text-gray-600">Final inspection during packaging to ensure food-grade materials and proper labeling.</p>
            @else
            <h3 class="text-xl font-bold text-green-900 mb-2">Pre-Export Audit</h3>
            <p class="text-gray-600">Complete documentation review and quality confirmation before shipment to customers.</p>
            @endif
          </div>
        </div>
      </div>
      @endfor
    </div>
  </div>
</section>

<!-- Sustainability Commitment -->
<section class="py-16 bg-green-900 text-white">
  <div class="container">
    <div class="max-w-4xl mx-auto text-center">
      <h2 class="text-3xl md:text-4xl font-bold mb-6">Sustainability Commitment</h2>
      <p class="text-xl text-gray-200 mb-8">
        Quality doesn't stop at the product. We're committed to sustainable practices that protect
        the environment, support local communities, and ensure the longevity of our farmlands for
        future generations. Our zero-waste philosophy and organic farming methods create a positive
        impact on both the planet and the purity of our herbs.
      </p>
      <a href="{{ route('contact') }}" class="btn btn-primary text-lg">Learn More About Our Practices</a>
    </div>
  </div>
</section>
@endsection
