<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\RentalRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RequestsController extends Controller
{
    public const PER_PAGE = 10;

    /**
     * Requests for the landlord's own listings only, newest first.
     */
    public function index(Request $request): View
    {
        $requests = RentalRequest::query()
            ->whereHas('property', fn ($query) => $query->where('landlord_id', $request->user()->id))
            ->with(['property.images', 'tenant'])
            ->latest()
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('landlord.requests.index', ['requests' => $requests]);
    }

    /**
     * Accept a pending request for one of the landlord's listings.
     */
    public function accept(Request $request, RentalRequest $rentalRequest): RedirectResponse
    {
        return $this->decide($request, $rentalRequest, RentalRequest::STATUSES[1]);
    }

    /**
     * Reject a pending request for one of the landlord's listings.
     */
    public function reject(Request $request, RentalRequest $rentalRequest): RedirectResponse
    {
        return $this->decide($request, $rentalRequest, RentalRequest::STATUSES[2]);
    }

    private function decide(Request $request, RentalRequest $rentalRequest, string $status): RedirectResponse
    {
        Gate::authorize('decide', $rentalRequest);

        $validated = $request->validate([
            'landlord_note' => ['nullable', 'string', 'max:500'],
        ]);

        $rentalRequest->update([
            'status' => $status,
            'landlord_note' => $validated['landlord_note'] ?? null,
            'decided_at' => now(),
        ]);

        $message = $status === RentalRequest::STATUSES[1]
            ? __('Request accepted.')
            : __('Request rejected.');

        return redirect()
            ->route('landlord.requests.index')
            ->with('status', $message);
    }
}
