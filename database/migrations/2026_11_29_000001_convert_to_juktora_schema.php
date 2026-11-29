<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Converts the buying-house schema into the Juktora Technologies schema.
 *
 * DATA LOSS: products, product categories, carousel slides, banners, home sections,
 * post categories, the post↔client pivot and obsolete settings are dropped (with their
 * uploaded files). Back up the database and storage/app/public before migrating.
 * contact_messages rows are copied into inquiries before the table is dropped.
 */
return new class extends Migration
{
    private const TRANSLATABLE = [
        'posts' => ['title', 'excerpt', 'body', 'meta_title', 'meta_description'],
        'faqs' => ['question', 'answer'],
        'site_pages' => ['title', 'subtitle', 'body', 'meta_title', 'meta_description', 'sections'],
        'stats' => ['label'],
    ];

    private const OBSOLETE_SETTINGS = [
        'hero_image', 'facility_image', 'why_choose_image', 'about_profile_image', 'md_name', 'md_title', 'md_email',
        'md_phone', 'md_bio', 'footer_col2_title', 'footer_col2_category', 'footer_col3_title', 'topbar_text',
        'topbar_left_text_size', 'topbar_font_size', 'site_theme', 'theme_primary', 'theme_background',
        'theme_surface', 'theme_text', 'theme_footer', 'header_logo_width', 'header_logo_height',
        'secondary_email', 'instagram_url',
    ];

    private const OBSOLETE_PERMISSIONS = [
        'products.manage', 'machines.manage', 'carousel.manage', 'banners.manage', 'product-categories.manage',
        'post-categories.manage', 'homepage.manage', 'messages.manage', 'stats.manage',
    ];

    public function up(): void
    {
        $this->dropObsoleteContent();
        $this->createNewTables();
        $this->copyContactMessages();
        $this->simplifyClients();
        $this->convertTranslatableColumns();
        $this->convertSettings();
        $this->renameFaqFlag();

        if (Schema::hasTable('permissions')) {
            $ids = DB::table('permissions')->whereIn('name', self::OBSOLETE_PERMISSIONS)->pluck('id');
            if (Schema::hasTable('role_has_permissions')) {
                DB::table('role_has_permissions')->whereIn('permission_id', $ids)->delete();
            }
            if (Schema::hasTable('model_has_permissions')) {
                DB::table('model_has_permissions')->whereIn('permission_id', $ids)->delete();
            }
            DB::table('permissions')->whereIn('id', $ids)->delete();
        }
    }

    private function dropObsoleteContent(): void
    {
        $disk = Storage::disk('public');
        foreach (['products' => 'image', 'product_categories' => 'image', 'carousel_slides' => 'image', 'banners' => 'image'] as $table => $column) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, $column)) {
                DB::table($table)->whereNotNull($column)->pluck($column)->each(fn ($path) => $disk->delete($path));
            }
        }

        Schema::disableForeignKeyConstraints();
        foreach (['post_client', 'post_post_category', 'post_categories', 'products', 'product_categories', 'carousel_slides', 'banners', 'home_sections', 'machines'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::enableForeignKeyConstraints();
    }

    private function createNewTables(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->string('slug')->unique();
            $table->json('short_description')->nullable();
            $table->json('description')->nullable();
            $table->string('icon', 60)->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('project_categories', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->string('slug')->unique();
            $table->foreignId('project_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('client_name', 150)->nullable();
            $table->json('summary')->nullable();
            $table->json('description')->nullable();
            $table->string('link_url', 500)->nullable();
            $table->json('tech_stack')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->unsignedBigInteger('cover_image_id')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'is_featured']);
        });

        Schema::create('project_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('thumb_path')->nullable();
            $table->json('alt')->nullable();
            $table->json('caption')->nullable();
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->foreign('cover_image_id')->references('id')->on('project_images')->nullOnDelete();
        });

        Schema::create('project_service', function (Blueprint $table) {
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->primary(['project_id', 'service_id']);
        });

        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->json('position');
            $table->json('bio')->nullable();
            $table->string('photo')->nullable();
            $table->json('links')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('pricing_plans', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->string('slug')->unique();
            $table->string('group_key', 60)->nullable();
            $table->json('group')->nullable();
            $table->json('audience')->nullable();
            $table->json('price_label')->nullable();
            $table->json('price_note')->nullable();
            $table->json('duration_label')->nullable();
            $table->json('features')->nullable();
            $table->json('badge')->nullable();
            $table->boolean('is_highlighted')->default(false);
            $table->json('cta_label')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->nullable()->unique();
            $table->string('type', 20)->default('contact');
            $table->string('locale', 5)->default('en');
            $table->string('name', 100);
            $table->string('email');
            $table->string('phone', 30)->nullable();
            $table->string('company', 150)->nullable();
            $table->string('service_slug')->nullable();
            $table->string('plan_slug')->nullable();
            $table->string('budget', 30)->nullable();
            $table->string('timeline', 30)->nullable();
            $table->text('message');
            $table->string('source_page')->nullable();
            $table->string('status', 20)->default('new');
            $table->text('admin_notes')->nullable();
            $table->string('auto_reply_status', 10)->default('skipped');
            $table->timestamp('admin_notified_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    private function copyContactMessages(): void
    {
        if (! Schema::hasTable('contact_messages')) {
            return;
        }

        DB::table('contact_messages')->orderBy('id')->get()->each(function ($row) {
            $message = trim((isset($row->subject) && $row->subject ? $row->subject."\n\n" : '').$row->message);
            $id = DB::table('inquiries')->insertGetId([
                'type' => 'contact',
                'locale' => 'en',
                'name' => mb_substr($row->name, 0, 100),
                'email' => $row->email,
                'phone' => $row->phone ? mb_substr($row->phone, 0, 30) : null,
                'message' => $message,
                'status' => $row->is_read ? 'contacted' : 'new',
                'auto_reply_status' => 'skipped',
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ]);
            DB::table('inquiries')->where('id', $id)->update(['reference' => 'JT-'.str_pad((string) $id, 6, '0', STR_PAD_LEFT)]);
        });

        Schema::drop('contact_messages');
    }

    private function simplifyClients(): void
    {
        if (! Schema::hasTable('clients')) {
            return;
        }

        if (Schema::hasColumn('clients', 'slug')) {
            Schema::table('clients', fn (Blueprint $table) => $table->dropUnique(['slug']));
        }
        $drop = array_values(array_filter(['slug', 'country', 'description'], fn ($c) => Schema::hasColumn('clients', $c)));
        if ($drop) {
            Schema::table('clients', fn (Blueprint $table) => $table->dropColumn($drop));
        }
        if (! Schema::hasColumn('clients', 'is_active')) {
            Schema::table('clients', fn (Blueprint $table) => $table->boolean('is_active')->default(true));
        }
    }

    /** Wrap legacy single-language values into {"en": old} JSON and change the column type to json. */
    private function convertTranslatableColumns(): void
    {
        foreach (self::TRANSLATABLE as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            $columns = array_values(array_filter($columns, fn ($c) => Schema::hasColumn($table, $c)));

            // 1) widen to longText so wrapped values always fit
            Schema::table($table, function (Blueprint $blueprint) use ($columns) {
                foreach ($columns as $column) {
                    $blueprint->longText($column)->nullable()->change();
                }
            });

            // 2) wrap values
            DB::table($table)->orderBy('id')->get()->each(function ($row) use ($table, $columns) {
                $update = [];
                foreach ($columns as $column) {
                    $value = $row->{$column};
                    if ($value === null) {
                        continue;
                    }
                    if ($column === 'sections') {
                        $decoded = json_decode($value, true);
                        $update[$column] = json_encode(['en' => is_array($decoded) ? $decoded : []], JSON_UNESCAPED_UNICODE);

                        continue;
                    }
                    $decoded = json_decode($value, true);
                    if (is_array($decoded) && array_key_exists('en', $decoded)) {
                        continue; // already converted
                    }
                    $update[$column] = json_encode(['en' => $value], JSON_UNESCAPED_UNICODE);
                }
                if ($update) {
                    DB::table($table)->where('id', $row->id)->update($update);
                }
            });

            // 3) json column type
            Schema::table($table, function (Blueprint $blueprint) use ($columns, $table) {
                foreach ($columns as $column) {
                    $required = in_array("$table.$column", ['posts.title', 'faqs.question', 'faqs.answer', 'site_pages.title', 'stats.label'], true);
                    $required ? $blueprint->json($column)->change() : $blueprint->json($column)->nullable()->change();
                }
            });
        }
    }

    private function convertSettings(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        $disk = Storage::disk('public');
        $obsolete = DB::table('settings')->whereIn('key', self::OBSOLETE_SETTINGS)->get();
        foreach ($obsolete as $row) {
            if (in_array($row->key, ['hero_image', 'facility_image', 'why_choose_image', 'about_profile_image'], true) && $row->value) {
                $disk->delete($row->value);
            }
        }
        DB::table('settings')->whereIn('key', self::OBSOLETE_SETTINGS)->delete();

        // Old brand defaults are replaced by the Juktora registry defaults.
        DB::table('settings')->whereIn('key', ['site_name', 'site_tagline', 'seo_default_title', 'seo_default_description', 'footer_about_text', 'header_cta_label', 'address', 'phone', 'whatsapp', 'email'])->delete();

        $translatable = collect(config('site.settings'))->where('translatable', true)->pluck('key')->all();
        DB::table('settings')->whereIn('key', $translatable)->get()->each(function ($row) {
            $decoded = json_decode((string) $row->value, true);
            if (is_array($decoded) && array_key_exists('en', $decoded)) {
                return;
            }
            DB::table('settings')->where('id', $row->id)->update(['value' => json_encode(['en' => (string) $row->value, 'bn' => ''], JSON_UNESCAPED_UNICODE)]);
        });
    }

    private function renameFaqFlag(): void
    {
        if (Schema::hasTable('faqs') && Schema::hasColumn('faqs', 'is_published')) {
            Schema::table('faqs', fn (Blueprint $table) => $table->renameColumn('is_published', 'is_active'));
        }
    }

    public function down(): void
    {
        // Irreversible for dropped content; this only removes the tables this migration created.
        Schema::disableForeignKeyConstraints();
        foreach (['project_service', 'project_images', 'projects', 'project_categories', 'services', 'team_members', 'pricing_plans', 'inquiries'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::enableForeignKeyConstraints();
    }
};
