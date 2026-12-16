<?php

namespace Database\Seeders;

use App\Models\ClientLogo;
use App\Models\GalleryItem;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo admin — change this password after first login (see README).
        User::updateOrCreate(
            ['email' => 'admin@alex.local'],
            ['name' => 'Alex Turner (Admin)', 'password' => Hash::make('Admin@12345')]
        );

        $settings = [
            ['site_name', 'Alex Turner', 'Site / designer name', 'general'],
            ['meta_title', 'Alex Turner — 3D Designer & Visual Artist', 'SEO title', 'seo'],
            ['meta_description', 'Portfolio of Alex Turner, a 3D designer crafting bold and memorable projects: 3D modeling, rendering, animation, product design and 3D printing models.', 'SEO description', 'seo'],
            ['hero_title', "HI, I'M ALEX", 'Hero headline', 'hero'],
            ['hero_kicker', 'A 3D DESIGNER PASSIONATE ABOUT CRAFTING BOLD AND MEMORABLE PROJECTS', 'Hero side text', 'hero'],
            ['about_heading', 'ABOUT ME', 'About heading', 'about'],
            ['about_text', "With over five years of experience in design, I specialize in branding, web design, and user experience. I love collaborating with businesses that want to stand out and showcase their best side. Let's create something amazing together!", 'About paragraph', 'about'],
            ['services_heading', 'SERVICES', 'Services heading', 'sections'],
            ['projects_heading', 'PROJECTS', 'Projects heading', 'sections'],
            ['testimonials_heading', 'What Clients Are Saying', 'Testimonials heading', 'sections'],
            ['contact_heading', "LET'S GET IN TOUCH", 'Contact heading', 'contact'],
            ['email', 'alex@3dturner.com', 'Contact email', 'contact'],
            ['phone', '+1 (555) 123-4567', 'Phone', 'contact'],
            ['address', '123 Creative Lane Suite 45, Design City CA 90210', 'Address', 'contact'],
            ['instagram', 'https://instagram.com/', 'Instagram URL', 'social'],
            ['facebook', 'https://facebook.com/', 'Facebook URL', 'social'],
            ['artstation', 'https://www.artstation.com/', 'ArtStation URL', 'social'],
            ['deviantart', 'https://www.deviantart.com/', 'DeviantArt URL', 'social'],
            ['footer_text', '© ' . date('Y') . ' Alex Turner. All rights reserved.', 'Footer line', 'general'],
        ];
        foreach ($settings as $i => [$key, $value, $label, $group]) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'label' => $label, 'group' => $group, 'sort_order' => $i + 1]);
        }

        $clients = [
            ['ProtoSphere', 'Innovations', 'fa-solid fa-globe'],
            ['Thelma Watson', 'Artist & Illustrator', 'fa-solid fa-palette'],
            ['Impact Creative', 'Studio', 'fa-solid fa-bolt'],
            ['SCALER', 'Graphic Design Tool', 'fa-solid fa-expand'],
            ['PIXEL FORGE', 'Game Studio', 'fa-solid fa-cube'],
            ['VIOLETA RUBIN', 'Jewellery Design', 'fa-solid fa-gem'],
        ];
        foreach ($clients as $i => [$name, $tagline, $icon]) {
            ClientLogo::updateOrCreate(['name' => $name], ['tagline' => $tagline, 'icon' => $icon, 'sort_order' => $i + 1, 'is_active' => true]);
        }

        $gallery = [
            ['Solar Bloom', 'Abstract 3D'], ['Deep Current', 'Abstract 3D'],
            ['Verdant Flow', 'Organic Render'], ['Amber Drift', 'Abstract 3D'],
            ['Neon Orchard', '3D Illustration'], ['Midnight Orbit', 'Abstract 3D'],
            ['Lagoon Geometry', 'Organic Render'], ['Violet Pulse', '3D Illustration'],
        ];
        foreach ($gallery as $i => [$title, $category]) {
            GalleryItem::updateOrCreate(['title' => $title], [
                'category' => $category, 'image' => 'images/gallery-' . ($i + 1) . '.jpg',
                'sort_order' => $i + 1, 'is_active' => true,
            ]);
        }

        $services = [
            ['3D MODELING', 'Detailed objects, characters, and environments crafted for games, products, and visualizations.', 'fa-solid fa-cube'],
            ['3D RENDERING', 'High-quality, photorealistic renders that showcase designs with realistic lighting, textures, and shadows.', 'fa-solid fa-camera'],
            ['3D ANIMATION', 'Dynamic animations to bring characters, products, or environments to life for marketing, gaming, or storytelling.', 'fa-solid fa-clapperboard'],
            ['PRODUCT DESIGN', 'Precise modeling and rendering for showcasing or prototyping consumer products.', 'fa-solid fa-pen-ruler'],
            ['3D PRINTING MODELS', 'Custom designs prepared and optimized for 3D printing, from first sketch to print-ready file.', 'fa-solid fa-print'],
        ];
        foreach ($services as $i => [$title, $desc, $icon]) {
            Service::updateOrCreate(['title' => $title], ['description' => $desc, 'icon' => $icon, 'sort_order' => $i + 1, 'is_active' => true]);
        }

        $projects = [
            ['Skyline Studios', 'skyline-studios', 'Skyline Studios', 'Environment Design', 2026,
                'A cinematic 3D environment series for Skyline Studios — layered mountain worlds, atmospheric lighting and hero shots built for their launch campaign.',
                'images/project-skyline-1.jpg', 'images/project-skyline-2.jpg'],
            ['Pixel Forge', 'pixel-forge', 'Pixel Forge', 'Game Art & Characters', 2025,
                'Stylized game-ready characters and lush organic props for Pixel Forge, optimized for real-time engines without losing the hand-crafted feel.',
                'images/project-pixelforge-1.jpg', 'images/project-pixelforge-2.jpg'],
            ['MetaForm Creations', 'metaform-creations', 'MetaForm Creations', 'Product Visualization', 2025,
                'Photoreal product visualizations for MetaForm Creations — abstract forms, studio lighting and materials that make every surface feel tangible.',
                'images/project-metaform-1.jpg', 'images/project-metaform-2.jpg'],
        ];
        foreach ($projects as $i => [$title, $slug, $client, $cat, $year, $desc, $img, $img2]) {
            Project::updateOrCreate(['slug' => $slug], [
                'title' => $title, 'client' => $client, 'category' => $cat, 'year' => $year,
                'description' => $desc, 'image' => $img, 'image_two' => $img2,
                'live_url' => '#', 'sort_order' => $i + 1, 'is_active' => true,
            ]);
        }

        $testimonials = [
            ['Michael T.', 'ProtoSphere Innovations', 'Product Lead', 'Alex transformed our rough concept into a stunning 3D showcase. The detail and lighting quality blew our whole team away.'],
            ['David R.', 'Apex Interactive', 'Creative Director', 'Fast, precise and endlessly creative. Our game environments finally look the way we always imagined them.'],
            ['Dr. Amanda K.', 'MedTech Visuals', 'Research Head', 'The medical device renders were flawless — accurate, clean and presentation-ready ahead of schedule.'],
            ['James E.', 'Prototype Design', 'Founder', 'From first sketch to print-ready model, Alex handled everything. Our prototype passed review on the first round.'],
            ['Rachel M.', 'MetaForm Creations', 'Marketing Manager', 'Working with Alex felt effortless. Every revision came back sharper, and our product launch visuals converted beautifully.'],
            ['David L.', 'VR Innovations', 'Technical Artist', 'Optimized, beautiful and delivered on time. Rare combination — Alex is now our first call for 3D work.'],
            ['Megan S.', 'Branson Marketing', 'Brand Strategist', 'The animated product film Alex made for us became the centerpiece of our campaign. Clients keep asking who made it.'],
            ['Sofia P.', 'Lumen Jewellery', 'Owner', 'Every gemstone and curve rendered with such care. Our online store finally shows the pieces as they deserve.'],
            ['Liam N.', 'Northwind Games', 'Art Lead', 'Bold ideas, honest timelines, gorgeous results. Alex raised the visual bar for our entire project.'],
        ];
        foreach ($testimonials as $i => [$name, $company, $role, $quote]) {
            Testimonial::updateOrCreate(['name' => $name, 'company' => $company], [
                'role' => $role, 'quote' => $quote, 'avatar' => 'images/avatar-' . ($i + 1) . '.png',
                'rating' => 5, 'sort_order' => $i + 1, 'is_active' => true,
            ]);
        }
    }
}
