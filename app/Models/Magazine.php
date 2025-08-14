<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Magazine extends Model
{
    protected $fillable = [
        'title',
        'edition',
        'month_year',
        'cover_image',
        'description',
        'file',
    ];
}
