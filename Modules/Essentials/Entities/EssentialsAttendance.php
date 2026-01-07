<?php

namespace Modules\Essentials\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class EssentialsAttendance extends Model
{
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(\App\User::class, 'user_id', 'id');
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(\Modules\Essentials\Entities\Shift::class, 'essentials_shift_id', 'id');
    }

    public function employeeAllowanceDeduction(): HasManyThrough
    {
        return $this->hasManyThrough(
            EssentialsAllowanceAndDeduction::class,
            EssentialsUserAllowancesAndDeduction::class,
            'user_id', // Foreign key pada tabel intermediate
            'id', // Foreign key pada tabel tujuan
            'user_id', // Primary key pada tabel sumber
            'allowance_deduction_id');
    }
}
