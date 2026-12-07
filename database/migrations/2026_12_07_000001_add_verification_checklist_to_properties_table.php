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
        Schema::table('properties', function (Blueprint $table) {
            $table->boolean('check_phone_confirmed')->default(false);
            $table->boolean('check_photos_original')->default(false);
            $table->boolean('check_ownership_sighted')->default(false);
            // NO ACTION instead of cascade: SQL Server rejects multiple cascade
            // paths (properties already cascade to users via landlord_id).
            $table->foreignId('verified_by')->nullable()->constrained('users')->noActionOnDelete();
            $table->timestamp('verified_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropConstrainedForeignId('verified_by');
            $table->dropColumn([
                'check_phone_confirmed',
                'check_photos_original',
                'check_ownership_sighted',
                'verified_at',
            ]);
        });
    }
};
