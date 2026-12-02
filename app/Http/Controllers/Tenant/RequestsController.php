<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\RentalRequestForm;
use App\Models\Property;
use App\Models\RentalRequest;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RequestsController extends Controller
{
    public const PER_PAGE = 10;

    /**
     * The tenant's own requests, newest first.
     */
    public function index(Request $request): View
    {
        $requests = RentalRequest::query()
            ->where('tenant_id', $request->user()->id)
            ->with(['property.landlord', 'property.images'])
            ->latest()
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('tenant.requests.index', ['requests' => $requests]);
    }

    /**
     * Send a rental request for a listing.
     */
    public function store(RentalRequestForm $request, Property $property): RedirectResponse
    {
        $allowed = Gate::inspect('create', [RentalRequest::class, $property]);

        if (! $allowed->allowed()) {
            return $this->alreadyPending($property, (string) $allowed->message());
        }

        try {
            $request->user()->rentalRequests()->create([
                ...$request->rentalAttributes(),
                'property_id' => $property->id,
                'status' => RentalRequest::STATUSES[0],
            ]);
        } catch (UniqueConstraintViolationException) {
            // Lost the race against the filtered unique index (e.g. a double
            // click that beat the disabled button). Same message as the policy.
            return $this->alreadyPending($property);
        }

        return redirect()
            ->route('properties.show', $property)
            ->with('status', __('Request sent — Pending'));
    }

    /**
     * Cancel one of the tenant's own pending requests.
     */
    public function cancel(Request $request, RentalRequest $rentalRequest): RedirectResponse
    {
        Gate::authorize('cancel', $rentalRequest);

        $rentalRequest->update(['status' => RentalRequest::STATUSES[3]]);

        return redirect()
            ->route('tenant.requests.index')
            ->with('status', __('Request cancelled.'));
    }

    private function alreadyPending(Property $property, ?string $message = null): RedirectResponse
    {
        return redirect()
            ->route('properties.show', $property)
            ->with('error', $message ?? __('You already have a pending request for this home.'));
    }
}
