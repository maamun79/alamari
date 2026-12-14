<?php

namespace App\Models;

use App\Models\Concerns\Sorted;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use Sorted;

    protected $fillable = ['title', 'text', 'sort'];
}
