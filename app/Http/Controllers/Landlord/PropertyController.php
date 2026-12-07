<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Http\Requests\PropertyRequest;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Services\ImageProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public const MAX_PHOTOS = 6;

    /** Per-photo upload limit in kilobytes (10 MB) — photos are resized before storing. */
    public const MAX_PHOTO_KB = 10240;

    public function __construct(private readonly ImageProcessor $images) {}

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
            $property->resetVerificationChecks();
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
        $request->validate(
            [
                'photos' => ['nullable', 'array', 'max:'.self::MAX_PHOTOS],
                'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::MAX_PHOTO_KB],
            ],
            [
                'photos.*.uploaded' => __('This photo could not be uploaded. Please choose a photo under 10 MB.'),
                'photos.*.max' => __('Each photo must be 10 MB or smaller.'),
                'photos.*.image' => __('Photos must be JPG, PNG or WebP.'),
                'photos.*.mimes' => __('Photos must be JPG, PNG or WebP.'),
            ],
        );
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
            $processed = $this->images->process($photo);

            $image = $property->images()->create([
                'path' => "properties/{$property->id}/".$photo->hashName(),
                'sort_order' => $nextOrder++,
                'mime_type' => $processed['mime_type'],
            ]);

            // Render's free filesystem is wiped on restarts, so the image
            // bytes live in the database, not on disk.
            PropertyImage::storeData($image, $processed['data'], $processed['mime_type']);
        }
    }
}
