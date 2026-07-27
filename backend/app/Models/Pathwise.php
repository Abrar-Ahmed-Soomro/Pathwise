<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pathwise extends Model
{
    protected $table = 'pathwise';

    protected $fillable = ['user_input', 'generated_plan', 'user_id'];

    protected $casts = [
        'user_input' => 'array',
        'generated_plan' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
