<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class coment extends Model
{
    use HasFactory;
    protected $table = 'coments';
   protected $fillable = ['post_id', 'name', 'comment'];

      public function post()
    {
        return $this->belongsTo(Post::class);
    }
}


