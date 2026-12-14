<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManpowerRole extends Model
{
    protected $fillable = ['manpower_group_id', 'name', 'qualifier', 'sort'];

    public function group(): BelongsTo
    {
        return $this->belongsTo(ManpowerGroup::class, 'manpower_group_id');
    }
}
