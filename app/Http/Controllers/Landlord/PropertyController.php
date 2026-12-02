<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Http\Requests\PropertyRequest;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public const MAX_PHOTOS = 6;

    /**
     * Display the landlord's listings.
     */
    public function index(Request $request): View
    {
        $properties = $request->user()
            ->properties()
            ->with('images')
            ->latest()
            ->get();

        return view('landlord.properties.index', [
            'properties' => $properties,
        ]);
    }

    /**
     * Show the form for creating a listing.
     */
    public function create(): View
    {
        return view('landlord.properties.form', [
            'property' => new Property([
                'type' => 'room',
                'furnishing' => 'unfurnished',
                'gender_preference' => 'any',
                'status' => 'available',
            ]),
        ]);
    }

    /**
     * Store a newly created listing.
     */
    public function store(PropertyRequest $request): RedirectResponse
    {
        $this->validatePhotos($request);

        $property = $request->user()->properties()->create($request->validated());

        $this->storePhotos($request, $property);

        return redirect()
            ->route('landlord.properties.index')
            ->with('status', __('Listing created. It will be reviewed by our team before it is shown as verified.'));
    }

    /**
     * Show the form for editing the listing.
     */
    public function edit(Request $request, Property $property): View
    {
        Gate::authorize('update', $property);

        return view('landlord.properties.form', [
            'property' => $property->load('images'),
        ]);
    }

    /**
     * Update the listing.
     */
    public function update(PropertyRequest $request, Property $property): RedirectResponse
    {
        Gate::authorize('update', $property);

        $attributes = $request->validated();

        if ($property->is_verified && $property->changesRequireReverification($attributes)) {
            $attributes['is_verified'] = false;
        }

        $property->update($attributes);

        $this->storePhotos($request, $property);

        return redirect()
            ->route('landlord.properties.index')
            ->with('status', __('Listing updated.'));
    }

    /**
     * Remove the listing.
     */
    public function destroy(Request $request, Property $property): RedirectResponse
    {
        Gate::authorize('delete', $property);

        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $property->delete();

        return redirect()
            ->route('landlord.properties.index')
            ->with('status', __('Listing deleted.'));
    }

    /**
     * Validate uploaded photos (type, size and count).
     */
    private function validatePhotos(Request $request): void
    {
        $request->validate([
            'photos' => ['nullable', 'array', 'max:'.self::MAX_PHOTOS],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);
    }

    /**
     * Store any uploaded photos (up to the remaining slots).
     */
    private function storePhotos(Request $request, Property $property): void
    {
        $photos = $request->file('photos', []);

        if (! is_array($photos) || $photos === []) {
            return;
        }

        $slotsLeft = self::MAX_PHOTOS - $property->images()->count();

        $photos = array_slice($photos, 0, max($slotsLeft, 0));

        $nextOrder = (int) $property->images()->max('sort_order') + 1;

        foreach ($photos as $photo) {
            $path = $photo->store("properties/{$property->id}", 'public');

            $property->images()->create([
                'path' => $path,
                'sort_order' => $nextOrder++,
            ]);
        }
    }
}
