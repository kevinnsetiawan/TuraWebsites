<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karya extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'content',
        'cover_image',
        'status',
    ];

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
