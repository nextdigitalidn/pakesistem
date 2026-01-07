<?php

namespace Modules\Superadmin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ModulePrice extends Model
{
    use SoftDeletes;

    protected $table = 'module_prices';

    protected $guarded = ['id'];

    protected $casts = [
        'price' => 'decimal:4',
        'is_active' => 'boolean',
        'is_one_time' => 'boolean',
    ];

    /**
     * Scope a query to only include active module prices.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    /**
     * Get all available modules with their prices
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getAvailableModules()
    {
        return self::active()
            ->orderBy('sort_order')
            ->orderBy('module_display_name')
            ->get();
    }

    /**
     * Get module price by module name
     *
     * @param  string  $module_name
     * @return ModulePrice|null
     */
    public static function getByModuleName($module_name)
    {
        return self::where('module_name', $module_name)
            ->active()
            ->first();
    }
}

