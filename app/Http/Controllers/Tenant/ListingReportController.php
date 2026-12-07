<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\ListingReport;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ListingReportController extends Controller
{
    /**
     * Send a report about a listing.
     */
    public function store(Request $request, Property $property): RedirectResponse
    {
        if (! $request->user()->isTenant()) {
            abort(403);
        }

        if (! $property->is_verified) {
            abort(404);
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', Rule::in(ListingReport::REASONS)],
            'details' => ['nullable', 'string', 'max:500'],
        ]);

        $report = ListingReport::query()
            ->where('property_id', $property->id)
            ->where('reporter_id', $request->user()->id)
            ->where('status', ListingReport::STATUSES[0])
            ->first();

        if ($report !== null) {
            return redirect()
                ->route('properties.show', $property)
                ->with('error', __('You already have an open report for this listing.'));
        }

        ListingReport::create([
            'property_id' => $property->id,
            'reporter_id' => $request->user()->id,
            'reason' => $validated['reason'],
            'details' => $validated['details'] ?? null,
            'status' => ListingReport::STATUSES[0],
        ]);

        return redirect()
            ->route('properties.show', $property)
            ->with('report_sent', true);
    }
}
