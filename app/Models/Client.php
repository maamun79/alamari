<?php

namespace App\Models;

use App\Models\Concerns\Sorted;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use Sorted;

    protected $fillable = ['name', 'logo', 'sort', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
