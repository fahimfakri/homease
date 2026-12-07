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
        Schema::create('listing_reports', function (Blueprint $table) {
            $table->id();
            // NO ACTION instead of cascade: SQL Server rejects multiple
            // cascade paths, and reports are kept as history when users/listings go.
            $table->foreignId('property_id')->constrained('properties')->noActionOnDelete();
            $table->foreignId('reporter_id')->constrained('users')->noActionOnDelete();
            $table->string('reason', 50); // looks fake or scam, wrong information, already rented, other
            $table->text('details')->nullable(); // max 500, enforced in validation
            $table->string('status', 20)->default('open'); // open, resolved
            $table->foreignId('resolved_by')->nullable()->constrained('users')->noActionOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        // One open report per (property, tenant). A filtered/partial unique
        // index — raw DDL, because the schema builder does not support filtered
        // indexes. Resolved reports stay multiple.
        DB::statement("CREATE UNIQUE INDEX listing_reports_one_open_per_property ON listing_reports (property_id, reporter_id) WHERE status = 'open'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listing_reports');
    }
};
