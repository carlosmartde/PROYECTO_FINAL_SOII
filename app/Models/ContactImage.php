<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['contact_id', 'image_path'])]
class ContactImage extends Model
{
    public $timestamps = false;

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
}
