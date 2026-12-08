<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_approved' => 'boolean'];
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
