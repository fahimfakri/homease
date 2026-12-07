<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ListingReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListingReportController extends Controller
{
    /**
     * Show the open listing reports.
     */
    public function index(): View
    {
        $reports = ListingReport::query()
            ->where('status', ListingReport::STATUSES[0])
            ->with(['property.landlord', 'reporter'])
            ->latest()
            ->get();

        return view('admin.reports.index', [
            'reports' => $reports,
        ]);
    }

    /**
     * Mark a report as resolved.
     */
    public function resolve(Request $request, ListingReport $report): RedirectResponse
    {
        if ($report->isOpen()) {
            $report->update([
                'status' => ListingReport::STATUSES[1],
                'resolved_by' => $request->user()->id,
                'resolved_at' => now(),
            ]);
        }

        return redirect()
            ->route('admin.reports.index')
            ->with('status', __('Report resolved.'));
    }

    /**
     * Mark a report as resolved and unverify its listing.
     */
    public function unverify(Request $request, ListingReport $report): RedirectResponse
    {
        $property = $report->property;

        if ($report->isOpen()) {
            $report->update([
                'status' => ListingReport::STATUSES[1],
                'resolved_by' => $request->user()->id,
                'resolved_at' => now(),
            ]);
        }

        if ($property->is_verified) {
            $property->fill(['is_verified' => false]);
            $property->resetVerificationChecks();
            $property->save();
        }

        return redirect()
            ->route('admin.reports.index')
            ->with('status', __('Report resolved and listing ":title" unverified.', ['title' => $property->title]));
    }
}
