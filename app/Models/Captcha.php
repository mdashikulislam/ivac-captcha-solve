<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Captcha extends Model
{
    protected $fillable = ['image', 'latter', 'case'];
    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image);
    }
}
