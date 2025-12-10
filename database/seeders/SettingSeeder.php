<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Contact Information
            ['key' => 'site_name', 'value' => 'VIDA HERBAL'],
            ['key' => 'site_tagline', 'value' => 'Premium Egyptian Herbs & Spices'],
            ['key' => 'contact_email', 'value' => 'info@vidaherbal-eg.com'],
            ['key' => 'contact_phone', 'value' => '+20 123 456 7890'],
            ['key' => 'contact_whatsapp', 'value' => '+20 123 456 7890'],
            ['key' => 'office_address', 'value' => '123 Industrial Zone, Cairo, Egypt'],
            
            // Business Hours
            ['key' => 'business_hours', 'value' => 'Saturday - Thursday: 9:00 AM - 6:00 PM'],
            
            // Social Media Links
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/vidaherbal'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/vidaherbal'],
            ['key' => 'linkedin_url', 'value' => 'https://linkedin.com/company/vidaherbal'],
            ['key' => 'twitter_url', 'value' => 'https://twitter.com/vidaherbal'],
            
            // SEO
            ['key' => 'meta_description', 'value' => 'VIDA HERBAL - Leading supplier of premium Egyptian herbs, spices, and seeds. Exporting quality natural products worldwide.'],
            ['key' => 'meta_keywords', 'value' => 'Egyptian herbs, herbs export, chamomile, peppermint, cumin, fennel seeds, spices, natural products'],
            
            // About
            ['key' => 'about_short', 'value' => 'VIDA HERBAL is a leading Egyptian exporter of premium herbs, spices, and seeds, serving international markets with quality natural products since 2010.'],
            ['key' => 'company_established', 'value' => '2010'],
            
            // Statistics
            ['key' => 'stats_countries_served', 'value' => '45'],
            ['key' => 'stats_products_variety', 'value' => '150'],
            ['key' => 'stats_annual_export', 'value' => '500+ Tons'],
            ['key' => 'stats_happy_clients', 'value' => '200+'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
