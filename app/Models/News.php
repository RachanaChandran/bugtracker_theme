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
        'type',
        'title',
        'description',
        'video_url',
        'source',
        'schedule_date_time',
        'location_latitude',
        'location_longitude',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
    ];

}