<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyImage extends Model
{
    protected $fillable = [
        'property_id',
        'path',
        'sort_order',
        'mime_type',
    ];

    protected function casts(): array
    {
        return [
            'property_id' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * URL for serving this photo; photos live in the database.
     */
    public function url(): string
    {
        return route('photos.show', $this);
    }

    /**
     * Store the raw image bytes (sqlsrv needs hex conversion for binary
     * parameters; its param encoding rejects raw byte strings).
     */
    public static function storeData(PropertyImage $image, string $data, string $mimeType): void
    {
        $connection = $image->getConnection();
        $grammar = $connection->getQueryGrammar();

        if ($connection->getDriverName() === 'sqlsrv') {
            $connection->statement(
                'UPDATE '.$grammar->wrapTable('property_images')
                .' SET '.$grammar->wrap('data').' = CONVERT(VARBINARY(MAX), ?, 1), '.$grammar->wrap('mime_type').' = ? WHERE '.$grammar->wrap('id').' = ?',
                ['0x'.bin2hex($data), $mimeType, $image->id],
            );

            $image->syncOriginal();
        } elseif ($connection->getDriverName() === 'pgsql') {
            // pgsql rejects raw bytes in a text parameter (invalid UTF-8), so send
            // hex and decode it into bytea on the server.
            $connection->statement(
                'UPDATE '.$grammar->wrapTable('property_images')
                .' SET '.$grammar->wrap('data').' = decode(?, \'hex\'), '.$grammar->wrap('mime_type').' = ? WHERE '.$grammar->wrap('id').' = ?',
                [bin2hex($data), $mimeType, $image->id],
            );

            $image->syncOriginal();
        } else {
            $image->forceFill(['data' => $data, 'mime_type' => $mimeType])->save();
        }
    }

    /**
     * Raw image bytes from the database.
     * Note: sqlsrv returns varbinary(max) as raw bytes, pgsql/sqlite as streams
     * or strings — all normalized to string by Eloquent's attribute access.
     */
    public function data(): string
    {
        $data = $this->getAttributes()['data'] ?? '';

        // pdo_pgsql returns bytea columns as stream resources.
        if (is_resource($data)) {
            $data = stream_get_contents($data);
        }

        return (string) $data;
    }

    /**
     * mime_type is stored next to the data column.
     */
    public function mimeType(): string
    {
        return (string) $this->getAttributes()['mime_type'] ?: 'image/jpeg';
    }
}
