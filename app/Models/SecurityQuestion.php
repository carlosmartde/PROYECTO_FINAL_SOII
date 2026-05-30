<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['question', 'is_active'])]
class SecurityQuestion extends Model
{
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
