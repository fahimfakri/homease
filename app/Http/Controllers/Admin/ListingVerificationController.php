<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListingVerificationController extends Controller
{
    /**
     * Show the unverified listings waiting for review.
     */
    public function index(): View
    {
        $properties = Property::where('is_verified', false)
            ->with(['landlord', 'images'])
            ->latest()
            ->get();

        return view('admin.verifications.index', [
            'properties' => $properties,
        ]);
    }

    /**
     * Approve the listing.
     */
    public function approve(Request $request, Property $property): RedirectResponse
    {
        $property->update([
            'is_verified' => true,
            'rejection_reason' => null,
        ]);

        return redirect()
            ->route('admin.verifications.index')
            ->with('status', __('Listing ":title" approved.', ['title' => $property->title]));
    }

    /**
     * Reject the listing with a short reason.
     */
    public function reject(Request $request, Property $property): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $property->update([
            'is_verified' => false,
            'rejection_reason' => $validated['reason'],
        ]);

        return redirect()
            ->route('admin.verifications.index')
            ->with('status', __('Listing ":title" rejected.', ['title' => $property->title]));
    }
}
