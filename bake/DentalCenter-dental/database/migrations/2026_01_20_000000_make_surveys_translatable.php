<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create Survey Translations
        Schema::create('survey_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_id')->constrained('surveys')->cascadeOnDelete();
            $table->string('locale')->index();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('success_message')->nullable();

            $table->unique(['survey_id', 'locale']);
        });

        // 2. Create Survey Question Translations
        Schema::create('survey_question_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_question_id')->constrained('survey_questions')->cascadeOnDelete();
            $table->string('locale')->index();
            $table->string('label');
            $table->text('description')->nullable();
            $table->string('placeholder')->nullable();
            $table->string('default_value')->nullable();

            $table->unique(['survey_question_id', 'locale'], 'sq_translations_unique');
        });

        // 3. Create Question Option Translations
        Schema::create('question_option_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_option_id')->constrained('question_options')->cascadeOnDelete();
            $table->string('locale')->index();
            $table->string('label');

            $table->unique(['question_option_id', 'locale'], 'qo_translations_unique');
        });

        // 4. Modify main tables
        Schema::table('surveys', function (Blueprint $table) {
            $table->boolean('is_translatable')->default(true)->after('slug');
            $table->dropColumn(['title', 'description', 'success_message']);
        });

        Schema::table('survey_questions', function (Blueprint $table) {
            $table->boolean('is_translatable')->default(true)->after('type');
            $table->dropColumn(['label', 'description', 'placeholder', 'default_value']);
        });

        Schema::table('question_options', function (Blueprint $table) {
            $table->boolean('is_translatable')->default(true)->after('question_id');
            $table->dropColumn(['label']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('question_options', function (Blueprint $table) {
            $table->string('label')->after('question_id');
            $table->dropColumn('is_translatable');
        });

        Schema::table('survey_questions', function (Blueprint $table) {
            $table->string('label')->after('type');
            $table->text('description')->nullable()->after('label');
            $table->string('placeholder')->nullable()->after('description');
            $table->string('default_value')->nullable()->after('placeholder');
            $table->dropColumn('is_translatable');
        });

        Schema::table('surveys', function (Blueprint $table) {
            $table->string('title')->after('id');
            $table->text('description')->nullable()->after('title');
            $table->text('success_message')->nullable()->after('randomize_questions');
            $table->dropColumn('is_translatable');
        });

        Schema::dropIfExists('question_option_translations');
        Schema::dropIfExists('survey_question_translations');
        Schema::dropIfExists('survey_translations');
    }
};
