<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadsTables extends Migration
{
    public function up()
    {
        // ── leads ────────────────────────────────────────────────────────
        Schema::create('leads', function (Blueprint $table) {
            $table->id();

            // Contact info
            $table->string('name');
            $table->string('phone', 30);
            $table->string('email', 255)->nullable();

            // Where did this lead come from?
            $table->enum('source', [
                'contact_form',
                'booking_form',
                'survey',
                'whatsapp',
                'walk_in',
                'referral',
                'social_media',
                'other',
            ])->default('contact_form');

            // What service are they interested in?
            $table->string('service_interest', 255)->nullable();

            // Pipeline status — mirrors the Kanban board columns
            $table->enum('status', [
                'new',
                'contacted',
                'interested',
                'booked',
                'converted',
                'lost',
            ])->default('new');

            // Which admin staff member is handling this lead?
            $table->foreignId('assigned_to')
                  ->nullable()
                  ->constrained('admins')
                  ->onDelete('set null');

            // Filled when the lead books an appointment
            $table->foreignId('converted_patient_id')
                  ->nullable()
                  ->constrained('patients')
                  ->onDelete('set null');
            $table->timestamp('converted_at')->nullable();

            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('status',      'idx_leads_status');
            $table->index('assigned_to', 'idx_leads_assigned');
            $table->index('phone',       'idx_leads_phone');
        });

        // ── lead_notes — activity log per lead ───────────────────────────
        Schema::create('lead_notes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lead_id')
                  ->constrained('leads')
                  ->onDelete('cascade');

            // Which admin wrote this note?
            $table->foreignId('admin_id')
                  ->nullable()
                  ->constrained('admins')
                  ->onDelete('set null');

            $table->text('note');

            // What action was taken? (called, whatsapp_sent, emailed, visited…)
            $table->string('action_taken', 100)->nullable();

            $table->timestamps();
        });

        // ── Now add the FK from patients → leads (safe: leads table exists) ──
        Schema::table('patients', function (Blueprint $table) {
            $table->foreign('lead_id')
                  ->references('id')
                  ->on('leads')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        // Remove FK from patients first
        Schema::table('patients', function (Blueprint $table) {
            try { $table->dropForeign(['lead_id']); } catch (\Exception $e) {}
        });

        Schema::dropIfExists('lead_notes');
        Schema::dropIfExists('leads');
    }
}
