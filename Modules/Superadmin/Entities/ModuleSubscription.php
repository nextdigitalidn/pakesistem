<?php

namespace Modules\Superadmin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ModuleSubscription extends Model
{
    use SoftDeletes;

    protected $table = 'module_subscriptions';

    protected $guarded = ['id'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'price' => 'decimal:4',
    ];

    /**
     * Get the business that owns the module subscription.
     */
    public function business()
    {
        return $this->belongsTo(\App\Business::class, 'business_id');
    }

    /**
     * Get the module price details for this subscription.
     */
    public function modulePrice()
    {
        return $this->belongsTo(\Modules\Superadmin\Entities\ModulePrice::class, 'module_name', 'module_name');
    }

    /**
     * Scope a query to only include approved subscriptions.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include active subscriptions.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        $date_today = \Carbon::today()->toDateString();
        
        return $query->where('status', 'approved')
            ->whereDate('start_date', '<=', $date_today)
            ->whereDate('end_date', '>=', $date_today);
    }

    /**
     * Check if subscription is active
     *
     * @return bool
     */
    public function isActive()
    {
        if ($this->status != 'approved') {
            return false;
        }

        $date_today = \Carbon::today();
        return $date_today->gte($this->start_date) && $date_today->lte($this->end_date);
    }

    /**
     * Get active module subscriptions for a business
     *
     * @param  int  $business_id
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getActiveModulesForBusiness($business_id)
    {
        return self::where('business_id', $business_id)
            ->active()
            ->pluck('module_name')
            ->toArray();
    }

    /**
     * Check if business has active subscription for a module
     *
     * @param  int  $business_id
     * @param  string  $module_name
     * @return bool
     */
    public static function hasActiveSubscription($business_id, $module_name)
    {
        return self::where('business_id', $business_id)
            ->where('module_name', $module_name)
            ->active()
            ->exists();
    }
}

