<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LanguageMaster extends Model
{
    use HasFactory;
    use SoftDeletes;


    protected $table = 'language_master';
    protected $fillable = [
        'id',
        'language',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
    ];


}