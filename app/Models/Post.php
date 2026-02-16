<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    // Kolom yang bisa diisi (fillable)
    protected $fillable = [
        'title',
        'content',
        'author',
    ];
}
