<?php

namespace App\Models;

use App\Models\Concerns\Sorted;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use Sorted;

    protected $fillable = ['kicker', 'title', 'title_outline', 'text', 'button_label', 'button_url', 'image', 'image_position', 'tab_title', 'tab_text', 'sort', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
