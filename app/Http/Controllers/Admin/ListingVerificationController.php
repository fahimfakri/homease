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
     * Approve the listing. All checklist boxes must be ticked.
     */
    public function approve(Request $request, Property $property): RedirectResponse
    {
        $validated = $request->validate([
            'check_phone_confirmed' => ['boolean'],
            'check_photos_original' => ['boolean'],
            'check_ownership_sighted' => ['boolean'],
        ]);

        $property->fill([
            ...array_fill_keys(Property::VERIFICATION_CHECKS, false),
            ...collect($validated)->map(fn () => true)->all(),
        ]);

        if (! $property->hasAllVerificationChecks()) {
            return redirect()
                ->route('admin.verifications.index')
                ->with('error', __('All three checks are required before approving ":title".', ['title' => $property->title]));
        }

        $property->fill([
            'is_verified' => true,
            'rejection_reason' => null,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ])->save();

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

        $property->fill([
            'is_verified' => false,
            'rejection_reason' => $validated['reason'],
        ]);
        $property->resetVerificationChecks();
        $property->save();

        return redirect()
            ->route('admin.verifications.index')
            ->with('status', __('Listing ":title" rejected.', ['title' => $property->title]));
    }
}
