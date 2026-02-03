<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'category_id',
        'location_id',
        'title',
        'slug',
        'description',
        'requirements',
        'benefits',
        'salary_min',
        'salary_max',
        'salary_type',
        'job_type',
        'experience_required',
        'vacancies',
        'deadline',
        'status',
        'is_featured',
        'views',
    ];

    protected $casts = [
        'salary_min' => 'decimal:0',
        'salary_max' => 'decimal:0',
        'experience_required' => 'integer',
        'vacancies' => 'integer',
        'deadline' => 'date',
        'is_featured' => 'boolean',
        'views' => 'integer',
    ];

    // Relationships
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function savedBy()
    {
        return $this->hasMany(SavedJob::class);
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeActive($query)
    {
        return $query->approved()
            ->where(function ($q) {
                $q->whereNull('deadline')
                    ->orWhere('deadline', '>=', now());
            });
    }

    // Helpers
    public function getSalaryRangeAttribute()
    {
        if ($this->salary_type === 'negotiable') {
            return 'Thỏa thuận';
        }

        $min = number_format((float) $this->salary_min);
        $max = number_format((float) $this->salary_max);

        if ($this->salary_min && $this->salary_max) {
            return "{$min} - {$max} VNĐ";
        } elseif ($this->salary_min) {
            return "Từ {$min} VNĐ";
        } elseif ($this->salary_max) {
            return "Đến {$max} VNĐ";
        }

        return 'Thỏa thuận';
    }

    public function getJobTypeDisplayAttribute()
    {
        $types = [
            'full-time' => 'Toàn thời gian',
            'part-time' => 'Bán thời gian',
            'contract' => 'Hợp đồng',
            'internship' => 'Thực tập',
            'remote' => 'Làm việc từ xa',
        ];

        return $types[$this->job_type] ?? $this->job_type;
    }

    public function getStatusDisplayAttribute()
    {
        $statuses = [
            'pending' => 'Chờ duyệt',
            'approved' => 'Đã duyệt',
            'rejected' => 'Từ chối',
            'closed' => 'Đã đóng',
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    public function incrementViews()
    {
        $this->increment('views');
    }
}
