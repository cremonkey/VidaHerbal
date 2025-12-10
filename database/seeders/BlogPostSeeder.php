<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'The Health Benefits of Egyptian Chamomile',
                'slug' => 'health-benefits-egyptian-chamomile',
                'excerpt' => 'Discover why Egyptian chamomile is considered the finest in the world and its remarkable health benefits.',
                'content' => '<p>Egyptian chamomile, particularly from the Fayoum region, is renowned globally for its superior quality and therapeutic properties. The unique climate and soil conditions of Egypt produce chamomile flowers with higher concentrations of essential oils and active compounds.</p>
<h2>Key Health Benefits</h2>
<ul>
<li><strong>Promotes Better Sleep:</strong> Chamomile tea is famous for its calming effects and ability to improve sleep quality.</li>
<li><strong>Digestive Health:</strong> Helps soothe stomach discomfort and supports healthy digestion.</li>
<li><strong>Anti-inflammatory Properties:</strong> Contains compounds that help reduce inflammation throughout the body.</li>
<li><strong>Immune System Support:</strong> Rich in antioxidants that strengthen the immune system.</li>
</ul>
<p>Our chamomile is harvested at peak bloom and carefully dried to preserve its natural properties, ensuring you receive the maximum health benefits in every cup.</p>',
                'category' => 'Health & Wellness',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Sustainable Farming Practices in Egyptian Herb Production',
                'slug' => 'sustainable-farming-egyptian-herbs',
                'excerpt' => 'Learn how VIDA HERBAL partners with local farmers to ensure sustainable and eco-friendly herb production.',
                'content' => '<p>At VIDA HERBAL, sustainability is at the heart of everything we do. We work closely with Egyptian farmers to implement sustainable agricultural practices that benefit both the environment and local communities.</p>
<h2>Our Sustainability Commitments</h2>
<ol>
<li><strong>Organic Farming Methods:</strong> We encourage the use of natural fertilizers and pest control methods.</li>
<li><strong>Water Conservation:</strong> Implementing efficient irrigation systems to minimize water usage.</li>
<li><strong>Fair Trade Practices:</strong> Ensuring fair compensation for local farmers and workers.</li>
<li><strong>Biodiversity Protection:</strong> Preserving natural habitats and promoting crop rotation.</li>
</ol>
<p>By choosing VIDA HERBAL products, you\'re supporting sustainable agriculture and helping preserve Egypt\'s rich agricultural heritage for future generations.</p>',
                'category' => 'Sustainability',
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'Cumin: The Spice that Conquered the World',
                'slug' => 'cumin-spice-history',
                'excerpt' => 'Explore the fascinating history of cumin and why Egyptian cumin is highly sought after in international markets.',
                'content' => '<p>Cumin has been a cornerstone of global cuisine for thousands of years, with Egypt playing a crucial role in its cultivation and trade since ancient times.</p>
<h2>Why Egyptian Cumin Stands Out</h2>
<p>Egyptian cumin is prized for its:</p>
<ul>
<li>Intense, warm flavor profile</li>
<li>High essential oil content</li>
<li>Consistent quality and purity</li>
<li>Rich, earthy aroma</li>
</ul>
<h2>Culinary Applications</h2>
<p>From Indian curries to Mexican tacos, cumin is incredibly versatile. It\'s used in spice blends like garam masala, curry powder, and baharat. Our cumin seeds are carefully selected and processed to maintain their natural oils and flavor compounds.</p>',
                'category' => 'Product Spotlight',
                'published_at' => now()->subDays(20),
            ],
            [
                'title' => 'Quality Control in Herbal Export: Our Standards',
                'slug' => 'quality-control-standards',
                'excerpt' => 'An inside look at VIDA HERBAL\'s rigorous quality control processes that ensure only the best products reach our customers.',
                'content' => '<p>Quality is never an accident at VIDA HERBAL. It is the result of meticulous attention to detail at every stage of production.</p>
<h2>Our Quality Assurance Process</h2>
<h3>1. Source Selection</h3>
<p>We partner only with certified farms that meet our strict cultivation standards.</p>
<h3>2. Harvest Timing</h3>
<p>Each herb and spice is harvested at its optimal maturity for maximum potency.</p>
<h3>3. Processing & Drying</h3>
<p>State-of-the-art facilities ensure proper drying and processing while preserving natural properties.</p>
<h3>4. Laboratory Testing</h3>
<p>Every batch undergoes comprehensive testing for:</p>
<ul>
<li>Purity levels</li>
<li>Moisture content</li>
<li>Microbiological safety</li>
<li>Heavy metals and contaminants</li>
</ul>
<h3>5. Packaging & Storage</h3>
<p>Products are packaged in food-grade materials and stored in climate-controlled facilities.</p>
<p>This commitment to quality has made VIDA HERBAL a trusted name in the international herbal market.</p>',
                'category' => 'Industry Trends',
                'published_at' => now()->subDays(30),
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::create($post);
        }
    }
}
