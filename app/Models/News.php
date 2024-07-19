<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $table = 'create_news';
    protected $fillable = [
        'id',
        'language',
        'category',
        'author',
        'minutes_to_read',
        'title',
        'description',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
    ];

}