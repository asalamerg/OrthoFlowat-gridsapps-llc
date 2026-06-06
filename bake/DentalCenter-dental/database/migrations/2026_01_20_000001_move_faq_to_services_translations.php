<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add faq to services_translations
        Schema::table('services_translations', function (Blueprint $table) {
            $table->json('faq')->nullable()->after('description');
        });

        // 2. Data Migration (Copy existing FAQ to services_translations for the default locale)
        // Note: We use raw SQL to avoid model dependency during migration
        $defaultLocale = config('app.locale', 'en');
        
        $services = DB::table('services')->whereNotNull('faq')->get();
        foreach ($services as $service) {
            DB::table('services_translations')
                ->where('services_id', $service->id)
                ->where('locale', $defaultLocale)
                ->update(['faq' => $service->faq]);
        }

        // 3. Drop faq from services table
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('faq');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->json('faq')->nullable();
        });

        // Copy data back (prefer default locale)
        $defaultLocale = config('app.locale', 'en');
        $translations = DB::table('services_translations')->whereNotNull('faq')->where('locale', $defaultLocale)->get();
        foreach ($translations as $translation) {
            DB::table('services')->where('id', $translation->services_id)->update(['faq' => $translation->faq]);
        }

        Schema::table('services_translations', function (Blueprint $table) {
            $table->dropColumn('faq');
        });
    }
};
