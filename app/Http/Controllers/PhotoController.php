<?php

namespace App\Http\Controllers;

use App\Models\PropertyImage;
use Illuminate\Http\Response;

class PhotoController extends Controller
{
    /**
     * Serve a listing photo stored in the database.
     */
    public function __invoke(PropertyImage $image): Response
    {
        $data = $image->data();

        if ($data === '') {
            abort(404);
        }

        return response($data, 200, [
            'Content-Type' => $image->mimeType(),
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
