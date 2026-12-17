<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpinSetting extends Model
{
    protected $table = 'spin_settings';

    protected $fillable = [
        'is_system_enabled'
    ];
}