<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Event;
use App\Models\Venue;
use App\Models\Influencer;
use App\Models\Testimonial;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get banners for the slider (top 2)
        $banners = Banner::where('is_active', 1)
            ->orderBy('order')
            ->get();

        // Get featured events (first slider)
        $featuredEvents = Event::where('status', 'published')
            ->where('is_featured', true)
            ->orderBy('event_date', 'asc')
            ->take(6)
            ->get();

        // Get venues
        $venues = Venue::where('status', 'active')
            ->withCount('events')
            ->orderBy('order')
            ->take(6)
            ->get();

        // Get trending events (second slider)
        $trendingEvents = Event::where('status', 'published')
            ->where('is_trending', true)
            ->orderBy('event_date', 'asc')
            ->take(6)
            ->get();

        // Get influencers/team members
        $influencers = Influencer::where('status', 'active')
            ->orderBy('order')
            ->take(6)
            ->get();

        // Get testimonials
        $testimonials = Testimonial::where('status', 'active')
            ->orderBy('order')
            ->take(6)
            ->get();

        // Get latest blog posts
        $latestPosts = Post::where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('pages.index', compact(
            'banners',
            'featuredEvents',
            'venues',
            'trendingEvents',
            'influencers',
            'testimonials',
            'latestPosts'
        ));
    }
}
