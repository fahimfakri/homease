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
        // Drop the over-broad constraint: uniqueness on (property_id, tenant_id, status)
        // wrongly blocks two cancelled or two rejected requests for the same property.
        $this->dropIndex();

        // Replace it with a partial unique index that only guards pending requests.
        // SQL Server needs a filtered index; SQLite and PostgreSQL use a partial
        // index with the same effect. All are raw DDL because the schema builder
        // has no cross-database filtered-index support.
        DB::statement("CREATE UNIQUE INDEX rental_requests_one_pending_per_property ON rental_requests (property_id, tenant_id) WHERE status = 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->dropIndex();

        DB::statement('CREATE UNIQUE INDEX rental_requests_one_pending_per_property ON rental_requests (property_id, tenant_id, status)');
    }

    /**
     * Drop the index in a driver-safe way. On PostgreSQL it is an index, not a
     * table constraint (so dropUnique's "drop constraint" fails), and on a fresh
     * database it may not exist yet, so use DROP INDEX IF EXISTS there.
     */
    private function dropIndex(): void
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS rental_requests_one_pending_per_property');

            return;
        }

        Schema::table('rental_requests', function (Blueprint $table) {
            $table->dropUnique('rental_requests_one_pending_per_property');
        });
    }
};
