<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pathwise extends Model
{
    protected $table = 'pathwise';

    protected $fillable = ['user_input', 'generated_plan'];

    protected $casts = [
        'user_input' => 'array',
        'generated_plan' => 'array',
    ];
}
