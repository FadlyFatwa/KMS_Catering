<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $table = 'comments';
    protected $fillable = [
        'knowledge_id',
        'user_id',
        'komentar',
        'parent_id'
    ];

    // Komentar induk
    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    // Balasan
     public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id')
                    ->with('user')
                    ->latest();
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function knowledge()
    {
        return $this->belongsTo(Knowledge::class);
    }

}
