<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\CarouselSlide;
use App\Models\Client;
use App\Models\Faq;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::role('admin')->orderBy('id')->first();
        $categories = ProductCategory::all()->keyBy('slug');
        $items = [
            ['Cotton jersey T-shirt', 'knitwear', 'T-shirt'], ['Pique polo shirt', 'knitwear', 'Polo'],
            ['Performance training top', 'sports', 'Activewear'], ['Lightweight running short', 'sports', 'Shorts'],
            ['Children’s cotton set', 'kids', 'Set'], ['Kids’ fleece hoodie', 'kids', 'Hoodie'],
            ['Stretch denim jacket', 'denim', 'Jacket'], ['Classic denim five-pocket trouser', 'denim', 'Trousers'],
            ['Woven overshirt', 'garments', 'Shirt'], ['Workwear trouser', 'garments', 'Trousers'],
            ['Cotton sleepwear set', 'knitwear', 'Sleepwear'], ['Lightweight casual dress', 'garments', 'Dress'],
        ];
        foreach ($items as $index => [$name, $categorySlug, $subcategory]) {
            Product::updateOrCreate(['slug' => 'sample-product-'.($index + 1)], [
                'name' => $name,
                'product_category_id' => $categories[$categorySlug]->id,
                'subcategory' => $subcategory,
                'description' => '<p>Editable example product description for sourcing enquiries.</p>',
                'fabrication' => 'Fabric details can be confirmed for each development.',
                'gsm_range' => null,
                'moq' => null,
                'is_featured' => $index < 6,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $postCategoryIds = PostCategory::orderBy('sort_order')->pluck('id')->all();
        $topics = [
            'Planning a garment development brief', 'Choosing a fabric for a new style',
            'What to include in a sample review', 'Questions to ask during factory selection',
            'Preparing a clear measurement specification', 'Coordinating inspection requirements',
            'Organising shipment documents early', 'Building a practical sourcing calendar',
        ];
        foreach ($topics as $index => $title) {
            $post = Post::updateOrCreate(['slug' => 'sample-note-'.($index + 1)], [
                'user_id' => $admin?->id,
                'title' => $title,
                'excerpt' => 'An editable example note about garment sourcing and development.',
                'body' => '<p>This sample article is placeholder content. Replace it with your own guidance and sourcing experience.</p>',
                'status' => 'published',
                'published_at' => now()->subDays($index),
                'is_featured' => $index === 0,
            ]);
            if ($postCategoryIds) {
                $post->categories()->sync([$postCategoryIds[$index % count($postCategoryIds)]]);
            }
        }

        foreach ([
            ['Sourcing support for your next collection', 'Discuss your product brief and timeline with our team.'],
            ['From development to delivery', 'A clear process for each sourcing request.'],
            ['Quality checks at key stages', 'Coordinate inspection requirements with your team.'],
        ] as $index => [$title, $subtitle]) {
            CarouselSlide::updateOrCreate(['title' => $title], [
                'subtitle' => $subtitle,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }

        foreach ([
            ['What details should I provide for a quote?', 'Share product type, target quantity, specifications, and delivery timing so the team can review your request.'],
            ['Can you help with product development?', 'Development and sampling support can be discussed for each product brief.'],
            ['How are quality checks arranged?', 'Inspection checkpoints are planned around the product and buyer requirements.'],
        ] as $index => [$question, $answer]) {
            Faq::updateOrCreate(['question' => $question], ['answer' => $answer, 'sort_order' => $index + 1]);
        }

        Client::firstOrCreate(['slug' => 'sample-client'], [
            'name' => 'Sample Client',
            'description' => 'Placeholder client record. Replace or remove before publishing.',
        ]);
    }
}
