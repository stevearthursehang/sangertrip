<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\Guide;
use App\Models\MediaGallery;

class HomeController extends Controller
{
    public function index()
    {
        // Get featured locations for homepage
        $featuredLocations = Location::where('type', 'mountain')
            ->orWhere('type', 'beach')
            ->limit(6)
            ->get();

        // Get verified guides for homepage
        $verifiedGuides = Guide::where('is_verified', true)
            ->with('user')
            ->limit(4)
            ->get();

        // Get published media gallery for homepage
        $mediaGalleries = MediaGallery::where('published', true)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        return view('welcome', compact('featuredLocations', 'verifiedGuides', 'mediaGalleries'));
    }

    public function destinations()
    {
        // Get all locations grouped by type
        $mountains = Location::where('type', 'mountain')->get();
        $beaches = Location::where('type', 'beach')->get();
        $others = Location::whereNotIn('type', ['mountain', 'beach'])->get();

        return view('frontend.destinations', compact('mountains', 'beaches', 'others'));
    }

    public function promotions()
    {
        // Get published promotions from media gallery
        $promotions = MediaGallery::where('published', true)
            ->where('type', 'promotion')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('frontend.promotions', compact('promotions'));
    }

    public function umkm()
    {
        // Get verified guides as UMKM (local guides)
        $localGuides = Guide::where('is_verified', true)
            ->with('user')
            ->get();

        // Get UMKM media from gallery
        $umkmMedia = MediaGallery::where('published', true)
            ->where('type', 'umkm')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('frontend.umkm', compact('localGuides', 'umkmMedia'));
    }
}
