<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function jobPosts()
    {
        return $this->hasMany(JobPost::class);
    }

    public function activeJobPosts()
    {
        return $this->jobPosts()->where('status', 'approved');
    }
}
