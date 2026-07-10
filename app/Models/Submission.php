<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'amount',
        'category',
        'attachment',
        'status',
    ];

 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}