<?php

namespace App\Models;

use App\Models\Concerns\Sorted;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use Sorted;

    public const GROUPS = ['Contracting', 'Manpower & Equipment', 'Construction', 'Building Systems'];

    protected $fillable = ['title', 'slug', 'group', 'icon', 'short', 'intro', 'scope', 'capabilities', 'image', 'on_home', 'sort', 'is_active'];
    protected $casts = ['is_active' => 'boolean', 'on_home' => 'boolean'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function workItems(): array { return static::lines($this->scope); }
    public function capabilityList(): array { return static::lines($this->capabilities); }
}
