<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['nama','deskripsi'];

    
    public function knowledge() {
        return $this->hasMany(Knowledge::class);
    }

}
