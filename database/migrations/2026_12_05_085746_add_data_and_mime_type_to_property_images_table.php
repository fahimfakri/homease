<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('property_images', function (Blueprint $table) {
            // Render's free filesystem is wiped on every restart, so photos now
            // live in the database instead of the public disk.
            $table->binary('data')->nullable();
            $table->string('mime_type')->nullable();
        });

        // Import existing disk photos into the new columns.
        DB::table('property_images')->orderBy('id')->chunk(100, function ($images) {
            foreach ($images as $image) {
                if (str_contains($image->path ?? '', '../')) {
                    continue;
                }

                $content = Storage::disk('public')->get($image->path);

                if ($content === null) {
                    continue;
                }

                $this->storeImageData($image->id, $content, $this->mimeType($image->path));
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('property_images', function (Blueprint $table) {
            $table->dropColumn(['data', 'mime_type']);
        });
    }

    private function mimeType(string $path): string
    {
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };
    }

    /**
     * Write image bytes into the data column in a driver-portable way:
     * SQL Server cannot bind binary params as plain strings, so the hex
     * form is converted server-side; other drivers bind the bytes directly.
     */
    private function storeImageData(int $imageId, string $data, string $mimeType): void
    {
        if (DB::connection()->getDriverName() === 'sqlsrv') {
            DB::statement(
                'UPDATE property_images SET data = CONVERT(VARBINARY(MAX), ?, 1), mime_type = ? WHERE id = ?',
                ['0x'.bin2hex($data), $mimeType, $imageId],
            );

            return;
        }

        DB::table('property_images')
            ->where('id', $imageId)
            ->update(['data' => $data, 'mime_type' => $mimeType]);
    }
};
