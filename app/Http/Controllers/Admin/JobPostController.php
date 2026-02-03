<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use Illuminate\Http\Request;

class JobPostController extends Controller
{
    public function index(Request $request)
    {
        $query = JobPost::with(['company', 'category', 'location']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $jobs = $query->latest()->paginate(15);

        return view('admin.jobs.index', compact('jobs'));
    }

    public function approve(JobPost $job)
    {
        $job->update(['status' => 'approved']);

        return back()->with('success', 'Tin tuyển dụng đã được duyệt.');
    }

    public function reject(JobPost $job)
    {
        $job->update(['status' => 'rejected']);

        return back()->with('success', 'Tin tuyển dụng đã bị từ chối.');
    }

    public function toggleFeatured(JobPost $job)
    {
        $job->update(['is_featured' => !$job->is_featured]);

        $status = $job->is_featured ? 'đánh dấu nổi bật' : 'bỏ đánh dấu nổi bật';
        return back()->with('success', "Tin tuyển dụng đã được {$status}.");
    }
}
