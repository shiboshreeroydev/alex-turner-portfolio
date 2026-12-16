<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ClientLogo extends Model
{
    protected $fillable = ['name', 'tagline', 'icon', 'logo', 'website', 'sort_order', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('sort_order')->orderBy('id'); }
}
