<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use IIluminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\SoftDeletes as EloquentSoftDeletes;

class Post extends Model
{
    use EloquentSoftDeletes;
    use HasFactory;
    protected $fillable = ['id', 'title', 'gambar', 'content'];
    protected $dates =['deleted_at'];

     public function coments()
    {
        return $this->hasMany(coment::class);
    }
    
}
