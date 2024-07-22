<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LanguageMaster extends Model
{
    use HasFactory;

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