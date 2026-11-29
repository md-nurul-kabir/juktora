<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('settings')->whereIn('key', ['hero_image', 'facility_image', 'why_choose_image'])->pluck('value') as $path) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        }
        DB::table('settings')->whereIn('key', ['hero_image', 'facility_image', 'why_choose_image'])->delete();
        DB::table('settings')->where('key', 'site_name')->where('value', 'LSA Apparels')->update(['value' => 'Bd Knitwears']);
        DB::table('settings')->where('key', 'seo_default_title')->where('value', 'LSA Apparels')->update(['value' => 'Bd Knitwears']);
        DB::table('permissions')->where('name', 'machines.manage')->delete();
        Schema::dropIfExists('machines');
    }

    public function down(): void
    {
        Schema::create('machines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('quantity')->default(1);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }
};
