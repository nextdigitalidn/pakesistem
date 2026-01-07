<?php

namespace Modules\Essentials\Entities;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shift extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'essentials_shifts';

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'holidays' => 'array',
    ];

    public function user_shifts($value = ''): HasMany
    {
        return $this->hasMany(EssentialsUserShift::class, 'essentials_shift_id');
    }

    public static function getGivenShiftInfo($business_id, $shift_id)
    {
        return self::where('business_id', $business_id)
            ->find($shift_id);
    }

    public function employeeShift(): HasManyThrough
    {
        return $this->hasManyThrough(User::class, EssentialsUserShift::class, 'essentials_shift_id', 'id', 'id', 'user_id');
    }

    public function essentialsUserShifts(): HasMany
    {
        return $this->hasMany(EssentialsUserShift::class);
    }

    public function shifts(): BelongsToMany
    {
        return $this->belongsToMany(EssentialsUserShift::class, 'essentials_shift_id', 'i');
    }
}
