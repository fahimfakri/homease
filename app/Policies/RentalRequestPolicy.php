<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\RentalRequest;
use App\Models\User;
use App\Support\Roles;
use Illuminate\Auth\Access\Response;

class RentalRequestPolicy
{
    /**
     * Only tenants can send rental requests.
     */
    public function create(User $user, Property $property): Response
    {
        if (! $user->isTenant()) {
            return Response::deny(__('Only tenants can send rental requests.'));
        }

        if (! $property->is_verified || $property->status !== Property::STATUSES[0]) {
            return Response::deny(__('This listing is not accepting rental requests.'));
        }

        $hasPending = RentalRequest::query()
            ->where('property_id', $property->id)
            ->where('tenant_id', $user->id)
            ->where('status', RentalRequest::STATUSES[0])
            ->exists();

        if ($hasPending) {
            return Response::deny(__('You already have a pending request for this home.'));
        }

        return Response::allow();
    }

    /**
     * A tenant can cancel their own pending request.
     */
    public function cancel(User $user, RentalRequest $rentalRequest): bool
    {
        return $user->is($rentalRequest->tenant) && $rentalRequest->isPending();
    }

    /**
     * A request may only be viewed by its tenant, the listing's landlord, or an admin.
     */
    public function view(User $user, RentalRequest $rentalRequest): bool
    {
        return $user->is($rentalRequest->tenant)
            || $user->is($rentalRequest->property->landlord)
            || $user->role === Roles::ADMIN;
    }

    /**
     * Only the landlord of the requested listing can accept or reject it.
     */
    public function decide(User $user, RentalRequest $rentalRequest): bool
    {
        return $user->is($rentalRequest->property->landlord) && $rentalRequest->isPending();
    }
}
