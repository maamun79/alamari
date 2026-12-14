<?php

namespace App\Models;

use App\Models\Concerns\Sorted;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManpowerGroup extends Model
{
    use Sorted;

    protected $fillable = ['title', 'slug', 'image', 'sort'];

    public function roles(): HasMany
    {
        return $this->hasMany(ManpowerRole::class)->orderBy('sort')->orderBy('id');
    }
}
