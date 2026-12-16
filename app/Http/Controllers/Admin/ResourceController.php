<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientLogo;
use App\Models\GalleryItem;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * One professional CRUD engine for every portfolio content type.
 * Field types: text, textarea, number, checkbox, image, url, email.
 */
class ResourceController extends Controller
{
    public static function definitions(): array
    {
        return [
            'clients' => [
                'model' => ClientLogo::class, 'title' => 'Client Logos', 'singular' => 'Client Logo',
                'icon' => 'fa-solid fa-building', 'list' => ['name', 'tagline', 'sort_order', 'is_active'],
                'fields' => [
                    'name' => ['label' => 'Client name', 'type' => 'text', 'rules' => 'required|string|max:160'],
                    'tagline' => ['label' => 'Tagline (small text under name)', 'type' => 'text', 'rules' => 'nullable|string|max:160'],
                    'icon' => ['label' => 'Font Awesome icon class (e.g. fa-solid fa-cube)', 'type' => 'text', 'rules' => 'nullable|string|max:80'],
                    'logo' => ['label' => 'Logo image (optional, replaces icon+name)', 'type' => 'image', 'rules' => 'nullable|image|max:4096'],
                    'website' => ['label' => 'Website URL', 'type' => 'url', 'rules' => 'nullable|url|max:255'],
                    'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:9999'],
                    'is_active' => ['label' => 'Visible on website', 'type' => 'checkbox', 'rules' => 'boolean'],
                ],
            ],
            'gallery' => [
                'model' => GalleryItem::class, 'title' => 'Gallery Items', 'singular' => 'Gallery Item',
                'icon' => 'fa-solid fa-images', 'list' => ['image', 'title', 'category', 'sort_order', 'is_active'],
                'fields' => [
                    'title' => ['label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:160'],
                    'category' => ['label' => 'Category', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                    'image' => ['label' => 'Artwork image', 'type' => 'image', 'rules' => 'nullable|image|max:8192'],
                    'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:9999'],
                    'is_active' => ['label' => 'Visible on website', 'type' => 'checkbox', 'rules' => 'boolean'],
                ],
            ],
            'services' => [
                'model' => Service::class, 'title' => 'Services', 'singular' => 'Service',
                'icon' => 'fa-solid fa-list-check', 'list' => ['title', 'sort_order', 'is_active'],
                'fields' => [
                    'title' => ['label' => 'Service title', 'type' => 'text', 'rules' => 'required|string|max:160'],
                    'description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|string|max:2000'],
                    'icon' => ['label' => 'Font Awesome icon class', 'type' => 'text', 'rules' => 'nullable|string|max:80'],
                    'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:9999'],
                    'is_active' => ['label' => 'Visible on website', 'type' => 'checkbox', 'rules' => 'boolean'],
                ],
            ],
            'projects' => [
                'model' => Project::class, 'title' => 'Projects', 'singular' => 'Project',
                'icon' => 'fa-solid fa-briefcase', 'list' => ['image', 'title', 'client', 'category', 'sort_order', 'is_active'],
                'fields' => [
                    'title' => ['label' => 'Project title', 'type' => 'text', 'rules' => 'required|string|max:180'],
                    'slug' => ['label' => 'URL slug (leave empty to auto-generate)', 'type' => 'text', 'rules' => 'nullable|string|max:180'],
                    'client' => ['label' => 'Client', 'type' => 'text', 'rules' => 'nullable|string|max:160'],
                    'category' => ['label' => 'Category', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                    'year' => ['label' => 'Year', 'type' => 'number', 'rules' => 'nullable|integer|min:1990|max:2100'],
                    'description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|string|max:5000'],
                    'image' => ['label' => 'Main image', 'type' => 'image', 'rules' => 'nullable|image|max:8192'],
                    'image_two' => ['label' => 'Second image', 'type' => 'image', 'rules' => 'nullable|image|max:8192'],
                    'live_url' => ['label' => 'Live project URL', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:9999'],
                    'is_active' => ['label' => 'Visible on website', 'type' => 'checkbox', 'rules' => 'boolean'],
                ],
            ],
            'testimonials' => [
                'model' => Testimonial::class, 'title' => 'Testimonials', 'singular' => 'Testimonial',
                'icon' => 'fa-solid fa-comments', 'list' => ['avatar', 'name', 'company', 'rating', 'sort_order', 'is_active'],
                'fields' => [
                    'name' => ['label' => 'Client name', 'type' => 'text', 'rules' => 'required|string|max:120'],
                    'company' => ['label' => 'Company', 'type' => 'text', 'rules' => 'nullable|string|max:160'],
                    'role' => ['label' => 'Role / job title', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                    'quote' => ['label' => 'Quote', 'type' => 'textarea', 'rules' => 'required|string|max:2000'],
                    'avatar' => ['label' => 'Avatar photo', 'type' => 'image', 'rules' => 'nullable|image|max:4096'],
                    'rating' => ['label' => 'Rating (1–5)', 'type' => 'number', 'rules' => 'nullable|integer|min:1|max:5'],
                    'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:9999'],
                    'is_active' => ['label' => 'Visible on website', 'type' => 'checkbox', 'rules' => 'boolean'],
                ],
            ],
        ];
    }

    protected function def(string $resource): array
    {
        abort_unless(isset(static::definitions()[$resource]), 404);
        return static::definitions()[$resource];
    }

    public function index(string $resource)
    {
        $def = $this->def($resource);
        $items = $def['model']::query()->orderBy('sort_order')->orderBy('id')->paginate(20);
        return view('admin.resource-index', compact('resource', 'def', 'items'));
    }

    public function create(string $resource)
    {
        $def = $this->def($resource);
        return view('admin.resource-form', ['resource' => $resource, 'def' => $def, 'item' => null]);
    }

    public function store(Request $request, string $resource)
    {
        $def = $this->def($resource);
        $data = $this->validated($request, $def, $resource, null);
        $item = $def['model']::create($data);
        return redirect()->route('admin.resource.index', $resource)
            ->with('toast', $def['singular'] . ' created successfully.');
    }

    public function edit(string $resource, int $id)
    {
        $def = $this->def($resource);
        $item = $def['model']::findOrFail($id);
        return view('admin.resource-form', compact('resource', 'def', 'item'));
    }

    public function update(Request $request, string $resource, int $id)
    {
        $def = $this->def($resource);
        $item = $def['model']::findOrFail($id);
        $item->update($this->validated($request, $def, $resource, $item));
        return redirect()->route('admin.resource.index', $resource)
            ->with('toast', $def['singular'] . ' updated successfully.');
    }

    public function destroy(string $resource, int $id)
    {
        $def = $this->def($resource);
        $item = $def['model']::findOrFail($id);
        foreach ($def['fields'] as $field => $cfg) {
            if ($cfg['type'] === 'image' && $item->{$field} && ! str_starts_with($item->{$field}, 'images/')) {
                Storage::disk('public')->delete($item->{$field});
            }
        }
        $item->delete();
        return redirect()->route('admin.resource.index', $resource)
            ->with('toast', $def['singular'] . ' deleted.');
    }

    protected function validated(Request $request, array $def, string $resource, $item): array
    {
        $rules = [];
        foreach ($def['fields'] as $field => $cfg) {
            $rules[$field] = $cfg['rules'];
        }
        if ($resource === 'projects') {
            $rules['slug'] = ['nullable', 'string', 'max:180',
                Rule::unique('projects', 'slug')->ignore($item?->id)];
        }
        $data = $request->validate($rules);

        foreach ($def['fields'] as $field => $cfg) {
            if ($cfg['type'] === 'checkbox') {
                $data[$field] = $request->boolean($field);
            }
            if ($cfg['type'] === 'number' && ($data[$field] ?? null) === null) {
                $data[$field] = $field === 'rating' ? 5 : 0;
                if ($field === 'year') {
                    $data[$field] = null;
                }
            }
            if ($cfg['type'] === 'image') {
                if ($request->hasFile($field)) {
                    if ($item && $item->{$field} && ! str_starts_with($item->{$field}, 'images/')) {
                        Storage::disk('public')->delete($item->{$field});
                    }
                    $data[$field] = $request->file($field)->store('uploads/' . $resource, 'public');
                } else {
                    unset($data[$field]); // keep existing image / seeded asset
                }
            }
        }
        if ($resource === 'projects') {
            $base = Str::slug(($data['slug'] ?? null) ?: $data['title']) ?: 'project';
            $slug = $base;
            $n = 2;
            while (Project::where('slug', $slug)->when($item, fn ($q) => $q->where('id', '!=', $item->id))->exists()) {
                $slug = $base . '-' . $n++;
            }
            $data['slug'] = $slug;
        }
        return $data;
    }
}
