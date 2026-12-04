<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('type', 20)->default('service')->index();
            $table->json('audience')->nullable();
            $table->json('own_offer')->nullable();
            $table->json('rent_offer')->nullable();
            $table->string('subdomain', 40)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropColumn(['type', 'audience', 'own_offer', 'rent_offer', 'subdomain']);
        });
    }
};
