<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ClientLogo;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'counts' => [
                'Projects' => Project::count(),
                'Services' => Service::count(),
                'Gallery Items' => GalleryItem::count(),
                'Client Logos' => ClientLogo::count(),
                'Testimonials' => Testimonial::count(),
                'Messages' => ContactMessage::count(),
                'Unread Messages' => ContactMessage::where('is_read', false)->count(),
            ],
            'recentMessages' => ContactMessage::latest()->take(6)->get(),
            'recentProjects' => Project::latest()->take(5)->get(),
        ]);
    }
}
