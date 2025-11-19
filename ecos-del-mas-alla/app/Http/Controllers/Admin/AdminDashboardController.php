<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\GalleryImage;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'chapters' => Chapter::count(),
            'gallery' => GalleryImage::count(),
            'users' => User::count(),
            'admins' => User::where('role', User::ROLE_ADMIN)->count(),
        ];

        $chapters = Chapter::latest()->get();
        $chapterMarkers = $chapters->map(function ($chapter) {
            return [
                'title' => $chapter->title,
                'summary' => $chapter->summary,
                'video_url' => $chapter->video_url,
                'lat' => $chapter->latitude,
                'lng' => $chapter->longitude,
                'location' => $chapter->location_name,
            ];
        })->values();
        $galleryImages = GalleryImage::latest()->limit(8)->get();
        $users = User::latest()->get();

        return view('admin.dashboard', compact('stats', 'chapters', 'galleryImages', 'users', 'chapterMarkers'));
    }
}

