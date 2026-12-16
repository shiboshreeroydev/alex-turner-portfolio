<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Project extends Model
{
    protected $fillable = ['title', 'slug', 'client', 'category', 'year', 'description', 'image', 'image_two', 'live_url', 'sort_order', 'is_active'];
    protected $casts = ['is_active' => 'boolean', 'year' => 'integer'];
    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort_order')->orderBy('id'); }
    public function getRouteKeyName(): string { return 'slug'; }
}
