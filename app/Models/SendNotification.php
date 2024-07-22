<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SendNotification extends Model
{
    use HasFactory;
    protected $table = 'send_notification';
    protected $fillable = [
        'id',
        'notification_type',
        'app_type',
        'title',
        'discription',
        'icon',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
    ];

}
