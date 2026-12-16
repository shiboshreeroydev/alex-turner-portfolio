<?php
namespace App\Http\Controllers;
use App\Models\ClientLogo;
use App\Models\GalleryItem;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            's' => Setting::map(),
            'clients' => ClientLogo::active()->get(),
            'gallery' => GalleryItem::active()->get(),
            'services' => Service::active()->get(),
            'projects' => Project::active()->get(),
            'testimonials' => Testimonial::active()->get(),
        ]);
    }
    public function project(Project $project)
    {
        abort_unless($project->is_active, 404);
        return view('project', [
            's' => Setting::map(),
            'project' => $project,
            'more' => Project::active()->where('id', '!=', $project->id)->get(),
        ]);
    }
}
