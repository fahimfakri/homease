<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\RentalRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PropertyController extends Controller
{
    public const PER_PAGE = 12;

    public const HOME_LISTING_COUNT = 6;

    public const SORTS = [
        'newest' => 'Newest',
        'price_asc' => 'Price: low to high',
        'price_desc' => 'Price: high to low',
    ];

    public function home(): View
    {
        $properties = Property::query()
            ->where('is_verified', true)
            ->where('status', Property::STATUSES[0])
            ->with(['landlord', 'images'])
            ->latest()
            ->take(self::HOME_LISTING_COUNT)
            ->get();

        return view('welcome', [
            'properties' => $properties,
            'stats' => [
                'verifiedListings' => Property::query()->where('is_verified', true)->count(),
                'landlords' => Property::query()->where('is_verified', true)->distinct()->count('landlord_id'),
                'locations' => Property::query()->where('is_verified', true)->distinct()->count('city'),
            ],
        ]);
    }

    public function index(Request $request): View
    {
        $properties = $this->searchQuery($request)
            ->with(['landlord', 'images'])
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('properties.index', [
            'properties' => $properties,
            'filters' => $this->filters($request),
            'sort' => $this->sort($request),
            'sorts' => self::SORTS,
            'verifiedListingsCount' => Property::query()
                ->where('is_verified', true)
                ->where('status', Property::STATUSES[0])
                ->count(),
        ]);
    }

    public function show(Request $request, Property $property): View
    {
        $user = $request->user();

        $canPreview = $user !== null
            && ($property->landlord_id === $user->id || $user->isAdmin());

        if (! $property->is_verified && ! $canPreview) {
            abort(404);
        }

        $property->load(['images', 'landlord']);

        $pendingRequest = $user !== null && $user->isTenant()
            ? $property->rentalRequests()
                ->where('tenant_id', $user->id)
                ->where('status', RentalRequest::STATUSES[0])
                ->first()
            : null;

        $waMessage = __('Hi, I found your listing \':title\' on HomeEase and I\'m interested. Is it still available?', [
            'title' => $property->title,
        ]);

        return view('properties.show', [
            'property' => $property,
            'isPreview' => ! $property->is_verified,
            'pendingRequest' => $pendingRequest,
            'waLink' => 'https://wa.me/'.$property->landlord->phone.'?text='.rawurlencode($waMessage),
        ]);
    }

    /**
     * Filtered and sorted query over the public listing set.
     */
    private function searchQuery(Request $request): Builder
    {
        $filters = $this->filters($request);

        $query = Property::query()
            ->where('is_verified', true)
            ->where('status', Property::STATUSES[0]);

        if ($filters['location'] !== '') {
            $like = '%'.escapeLikeWildcards($filters['location']).'%';

            $query->where(function (Builder $q) use ($like) {
                $q->whereRaw('state LIKE ? ESCAPE \'\\\'', [$like])
                    ->orWhereRaw('city LIKE ? ESCAPE \'\\\'', [$like])
                    ->orWhereRaw('area LIKE ? ESCAPE \'\\\'', [$like]);
            });
        }

        if ($filters['type'] !== '') {
            $query->where('type', $filters['type']);
        }

        if ($filters['maxRent'] !== null) {
            $query->where('price_per_month', '<=', $filters['maxRent']);
        }

        if ($filters['gender'] !== '') {
            $query->where('gender_preference', $filters['gender']);
        }

        return match ($this->sort($request)) {
            'price_asc' => $query->orderBy('price_per_month'),
            'price_desc' => $query->orderByDesc('price_per_month'),
            default => $query->latest(),
        };
    }

    /**
     * Validated filter values, with defaults when absent or invalid.
     */
    private function filters(Request $request): array
    {
        $maxRent = $request->input('max_rent');

        return [
            'location' => trim((string) $request->input('location', '')),
            'type' => in_array($request->input('type'), Property::TYPES, true) ? (string) $request->input('type') : '',
            'maxRent' => is_numeric($maxRent) && (float) $maxRent >= 0 ? (float) $maxRent : null,
            'gender' => in_array($request->input('gender'), Property::GENDER_PREFERENCES, true) ? (string) $request->input('gender') : '',
        ];
    }

    private function sort(Request $request): string
    {
        return array_key_exists($request->input('sort'), self::SORTS)
            ? (string) $request->input('sort')
            : 'newest';
    }
}

if (! function_exists('escapeLikeWildcards')) {
    /**
     * Escape LIKE wildcards so user input is matched literally.
     * '\' '%' '_' everywhere; '[' additionally on SQL Server, where it
     * is a wildcard only inside a character class.
     */
    function escapeLikeWildcards(string $value): string
    {
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);

        return DB::connection()->getDriverName() === 'sqlsrv'
            ? str_replace('[', '\\[', $escaped)
            : $escaped;
    }
}
