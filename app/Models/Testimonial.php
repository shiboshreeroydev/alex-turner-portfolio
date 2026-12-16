<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Testimonial extends Model
{
    protected $fillable = ['name', 'company', 'role', 'quote', 'avatar', 'rating', 'sort_order', 'is_active'];
    protected $casts = ['is_active' => 'boolean', 'rating' => 'integer'];
    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort_order')->orderBy('id'); }
}
