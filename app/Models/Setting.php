<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Setting extends Model
{
    protected $fillable = ['key', 'value', 'label', 'group', 'sort_order'];
    /** All settings as key => value (one query). */
    public static function map(): array
    {
        return static::query()->pluck('value', 'key')->all();
    }
    public static function get(string $key, ?string $default = null): ?string
    {
        $value = static::query()->where('key', $key)->value('value');
        return ($value === null || $value === '') ? $default : $value;
    }
}
