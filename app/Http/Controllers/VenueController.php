<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    /**
     * Display a listing of venues
     */
    public function index(Request $request)
    {
        $query = Venue::with('events')->active();

        // Apply filters
        if ($request->has('location')) {
            $query->where('location', $request->location);
        }

        // Search functionality
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
            });
        }

        //$query->orderBy('name', 'asc');

        $venues = $query->orderBy('order')->paginate(12);
        // dd($venues);
        return view('pages.venues.index', compact('venues'));
    }

    /**
     * Display venues by location
     */
    public function byLocation($location)
    {
        $venues = Venue::with('events')
            ->active()
            ->where('location', $location)
            ->orderBy('order')
            ->paginate(12);

        return view('pages.venues.index', compact('venues', 'location'));
    }

    /**
     * Display the specified venue
     */
    public function show_old($slug)
    {
        $venue = Venue::with(['events' => function($query) {
            $query->active()->upcoming()->orderBy('start_date');
        }])->where('slug', $slug)->firstOrFail();

        return view('pages.venues.show', compact('venue'));
    }

    public function show($slug)
    {
        $venue = Venue::with(['events' => function($query) {
                $query->where('is_active', true)
                      ->where('event_date', '>=', now())
                      ->orderBy('event_date', 'asc');
            }])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Get related venues in same location
        $relatedVenues = Venue::where('location_slug', $venue->location_slug)
            ->where('id', '!=', $venue->id)
            ->where('is_active', true)
            ->get();

        return view('pages.venues.show', compact('venue', 'relatedVenues'));
    }
}
