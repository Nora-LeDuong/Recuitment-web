<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date_of_birth',
        'gender',
        'address',
        'bio',
        'skills',
        'experience_years',
        'education_level',
        'desired_salary',
        'desired_position',
        'is_available',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'experience_years' => 'integer',
        'is_available' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cvs()
    {
        return $this->hasMany(Cv::class);
    }

    public function defaultCv()
    {
        return $this->cvs()->where('is_default', true)->first();
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function savedJobs()
    {
        return $this->hasMany(SavedJob::class);
    }

    public function hasApplied(JobPost $jobPost): bool
    {
        return $this->applications()->where('job_post_id', $jobPost->id)->exists();
    }

    public function hasSaved(JobPost $jobPost): bool
    {
        return $this->savedJobs()->where('job_post_id', $jobPost->id)->exists();
    }
}
