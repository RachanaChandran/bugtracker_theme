<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SendNotification extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'send_notification';
    protected $fillable = [
        'id',
        'notification_type',
        'app_type',
        'title',
        'discription',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
    ];

}
