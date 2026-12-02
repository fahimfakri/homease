<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\PropertyImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PropertyImageController extends Controller
{
    /**
     * Delete one photo of a listing owned by the landlord.
     */
    public function destroy(Request $request, PropertyImage $image): RedirectResponse
    {
        $property = $image->property;

        Gate::authorize('update', $property);

        Storage::disk('public')->delete($image->path);

        $image->delete();

        return redirect()
            ->route('landlord.properties.edit', $property)
            ->with('status', __('Photo deleted.'));
    }
}
