<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rental_requests', function (Blueprint $table) {
            $table->id();
            // NO ACTION (default) instead of cascade: SQL Server rejects multiple
            // cascade paths, and requests are kept as history when users/listings go.
            $table->foreignId('property_id')->constrained('properties')->noActionOnDelete();
            $table->foreignId('tenant_id')->constrained('users')->noActionOnDelete();
            $table->date('move_in_date');
            $table->unsignedTinyInteger('duration_months'); // 1-24
            $table->text('message')->nullable(); // max 1000, enforced in validation
            $table->string('status', 20)->default('pending'); // pending, accepted, rejected, cancelled
            $table->text('landlord_note')->nullable(); // max 500, enforced in validation
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
        });

        // One pending request per (property, tenant). A filtered/partial unique
        // index — raw DDL, because the schema builder does not support filtered
        // indexes. Decided/cancelled requests stay multiple.
        DB::statement('CREATE UNIQUE INDEX rental_requests_one_pending_per_property ON rental_requests (property_id, tenant_id) WHERE status = \'pending\'');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_requests');
    }
};
