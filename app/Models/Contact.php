<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['user_id', 'first_name', 'last_name', 'email', 'phone', 'address', 'city', 'country', 'notes', 'is_favorite'])]
class Contact extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function image()
    {
        return $this->hasOne(ContactImage::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'contact_category');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
}
