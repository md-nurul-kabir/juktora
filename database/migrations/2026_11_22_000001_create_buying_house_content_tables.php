<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('icon')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('show_in_menu')->default(true);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('post_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('post_post_category', function (Blueprint $table) {
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('post_category_id')->constrained()->cascadeOnDelete();
            $table->primary(['post_id', 'post_category_id']);
        });

        Schema::create('carousel_slides', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('subtitle', 255)->nullable();
            $table->string('image')->nullable();
            $table->string('link_url', 255)->nullable();
            $table->string('button_label', 60)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('placement', 30);
            $table->string('title', 150)->nullable();
            $table->string('image')->nullable();
            $table->string('link_url')->nullable();
            $table->boolean('open_in_new_tab')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['placement', 'is_active', 'sort_order']);
        });

        Schema::create('stats', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('value', 40);
            $table->string('icon')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('site_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('hero_image')->nullable();
            $table->longText('body')->nullable();
            $table->json('sections')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 300)->nullable();
            $table->timestamps();
        });

        Schema::create('home_sections', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('title');
            $table->string('highlight')->nullable();
            $table->text('subtitle')->nullable();
            $table->unsignedInteger('item_limit')->nullable();
            $table->json('config')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('product_category_id')->nullable()->constrained()->restrictOnDelete();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('view_count')->default(0);
            $table->string('moq')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->index(['product_category_id', 'is_active']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->unsignedBigInteger('view_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 300)->nullable();
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->unsignedInteger('sort_order')->default(0);
        });

        foreach ([['Knitwear', 'knitwear'], ['Sports', 'sports'], ['Kids', 'kids'], ['Denim', 'denim'], ['Garments', 'garments']] as $index => [$name, $slug]) {
            DB::table('product_categories')->insertOrIgnore([
                'name' => $name,
                'slug' => $slug,
                'sort_order' => $index + 1,
                'is_active' => true,
                'show_in_menu' => true,
                'is_default' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        DB::table('products')->where('category', 'kidswear')->update(['product_category_id' => DB::table('product_categories')->where('slug', 'kids')->value('id')]);
        DB::table('products')->whereIn('category', ['menswear', 'womenswear'])->update(['product_category_id' => DB::table('product_categories')->where('slug', 'garments')->value('id')]);

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['category', 'subcategory']);
            $table->dropColumn('category');
            $table->foreignId('product_category_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->enum('category', ['menswear', 'womenswear', 'kidswear'])->default('menswear');
            $table->index(['category', 'subcategory']);
        });
        DB::table('products')->whereIn('product_category_id', DB::table('product_categories')->where('slug', 'kids')->select('id'))->update(['category' => 'kidswear']);
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['product_category_id', 'is_active']);
            $table->dropConstrainedForeignId('product_category_id');
            $table->dropColumn(['is_active', 'view_count', 'moq', 'sort_order']);
        });
        Schema::dropIfExists('home_sections');
        Schema::dropIfExists('site_pages');
        Schema::dropIfExists('stats');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('carousel_slides');
        Schema::dropIfExists('post_post_category');
        Schema::dropIfExists('post_categories');
        Schema::dropIfExists('product_categories');
        Schema::table('posts', fn (Blueprint $table) => $table->dropColumn(['view_count', 'is_featured', 'meta_title', 'meta_description']));
        Schema::table('clients', fn (Blueprint $table) => $table->dropColumn('sort_order'));
    }
};
