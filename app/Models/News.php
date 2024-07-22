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
        'title',
        'description',
        'video_url',
        'source',
        'schedule_date',
        'schedule_time',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
    ];

}