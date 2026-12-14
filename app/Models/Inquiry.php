<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    public const TYPES = ['Request for proposal', 'Manpower request', 'Equipment services', 'General inquiry'];

    protected $fillable = ['name', 'company', 'email', 'phone', 'type', 'service', 'message', 'ip', 'read_at'];
    protected $casts = ['read_at' => 'datetime'];
}
