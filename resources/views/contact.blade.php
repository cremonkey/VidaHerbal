@extends('layouts.app')

@section('title', 'Contact Us')
@section('meta_description', 'Get in touch with VIDA HERBAL for bulk herb orders, inquiries, and partnerships.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-green-900 to-green-800 text-white py-20">
  <div class="container text-center">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">Get In Touch</h1>
    <p class="text-xl text-gray-200">We're here to help with your herbal product needs</p>
  </div>
</section>

<!-- Contact Section -->
<section class="py-16">
  <div class="container">
    <div class="grid md:grid-cols-2 gap-12">
      
      <!-- Contact Form -->
      <div class="slide-up">
        <h2 class="text-3xl font-bold text-green-900 mb-6">Send Us a Message</h2>
        
        <form action="{{ route('contact.store') }}"method="POST" class="space-y-6">
          @csrf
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

          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input type="tel" class="form-input" name="phone" value="{{ old('phone') }}">
          </div>

          <div class="form-group">
            <label class="form-label">Product Interest</label>
            <input type="text" class="form-input" name="product_interest" placeholder="Optional" value="{{ old('product_interest') }}">
          </div>

          <div class="form-group">
            <label class="form-label">Message *</label>
            <textarea class="form-textarea" name="message" required placeholder="Please provide details about your inquiry...">{{ old('message') }}</textarea>
            @error('message')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
          </div>

          <button type="submit" class="btn btn-primary w-full text-lg">Send Message</button>
          
          <p class="text-sm text-gray-600">* Required fields. We typically respond within 24 hours.</p>
        </form>
      </div>

      <!-- Contact Information -->
      <div class="space-y-8 slide-up">
        <div>
          <h2 class="text-3xl font-bold text-green-900 mb-6">Contact Information</h2>
          
          <div class="space-y-6">
            <!-- Office Address -->
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 bg-green-900 rounded-full flex items-center justify-center flex-shrink-0 text-2xl">📍</div>
              <div>
                <h3 class="font-semibold text-green-900 mb-1">Office Location</h3>
                <p class="text-gray-600">{{ $settings['office_address'] ?? 'Fayoum, Egypt' }}</p>
              </div>
            </div>

            <!-- Phone -->
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 bg-green-900 rounded-full flex items-center justify-center flex-shrink-0 text-2xl">📞</div>
              <div>
                <h3 class="font-semibold text-green-900 mb-1">Phone</h3>
                <p class="text-gray-600">
                  {{ $settings['contact_phone'] ?? '+20 123 456 7890' }}<br>
                  <span class="text-sm">{{ $settings['business_hours'] ?? 'Mon-Fri: 9:00 AM - 6:00 PM' }}</span>
                </p>
              </div>
            </div>

            <!-- WhatsApp -->
            @if(isset($settings['contact_whatsapp']))
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center flex-shrink-0 text-2xl">💬</div>
              <div>
                <h3 class="font-semibold text-green-900 mb-1">WhatsApp</h3>
                <p class="text-gray-600">
                  {{ $settings['contact_whatsapp'] }}<br>
                  <a href="https://wa.me/{{ str_replace(['+', ' '], '', $settings['contact_whatsapp']) }}" target="_blank" class="text-green-600 hover:text-green-700 font-semibold">
                    Click to Chat →
                  </a>
                </p>
              </div>
            </div>
            @endif

            <!-- Email -->
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 bg-green-900 rounded-full flex items-center justify-center flex-shrink-0 text-2xl">✉️</div>
              <div>
                <h3 class="font-semibold text-green-900 mb-1">Email</h3>
                <p class="text-gray-600">
                  <a href="mailto:{{ $settings['contact_email'] ?? 'info@vidaherbal-eg.com' }}" class="text-green-600 hover:text-green-700">
                    {{ $settings['contact_email'] ?? 'info@vidaherbal-eg.com' }}
                  </a>
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Quick Contact Buttons -->
        <div class="bg-yellow-50 p-6 rounded-xl border-2 border-yellow-200">
          <h3 class="font-semibold text-green-900 mb-4">Quick Contact</h3>
          <div class="space-y-3">
            @if(isset($settings['contact_whatsapp']))
            <a href="https://wa.me/{{ str_replace(['+', ' '], '', $settings['contact_whatsapp']) }}" target="_blank" class="btn btn-secondary w-full flex items-center justify-center gap-2">
              <span class="text-xl">💬</span> Chat on WhatsApp
            </a>
            @endif
            <a href="mailto:{{ $settings['contact_email'] ?? 'info@vidaherbal-eg.com' }}" class="btn btn-outline w-full flex items-center justify-center gap-2">
              <span class="text-xl">✉️</span> Send Email
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Map Section -->
<section class="py-16 bg-gray-50">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Find Us on the Map</h2>
      <p class="section-subtitle">Located in Fayoum, Egypt</p>
    </div>

    <div class="max-w-5xl mx-auto">
      <div class="bg-white p-4 rounded-xl shadow-lg">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d435519.22748374315!2d30.58579837109375!3d29.308847800000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14581b1ab9c12a1f%3A0x38f0c42f43b8c68b!2sFaiyum%2C%20Faiyum%20Governorate%2C%20Egypt!5e0!3m2!1sen!2sus!4v1234567890123!5m2!1sen!2sus"
          width="100%" height="450" style="border:0; border-radius: 12px;" allowfullscreen="" loading="lazy">
        </iframe>
      </div>
    </div>
  </div>
</section>
@endsection
