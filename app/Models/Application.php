<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_post_id',
        'candidate_id',
        'cv_id',
        'cover_letter',
        'status',
        'employer_notes',
    ];

    public function jobPost()
    {
        return $this->belongsTo(JobPost::class);
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function cv()
    {
        return $this->belongsTo(Cv::class);
    }

    public function getStatusDisplayAttribute()
    {
        $statuses = [
            'pending' => 'Chờ xem xét',
            'reviewed' => 'Đã xem',
            'shortlisted' => 'Danh sách ngắn',
            'interviewed' => 'Đã phỏng vấn',
            'accepted' => 'Được chấp nhận',
            'rejected' => 'Bị từ chối',
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'warning',
            'reviewed' => 'info',
            'shortlisted' => 'primary',
            'interviewed' => 'secondary',
            'accepted' => 'success',
            'rejected' => 'danger',
        ];

        return $colors[$this->status] ?? 'secondary';
    }
}
