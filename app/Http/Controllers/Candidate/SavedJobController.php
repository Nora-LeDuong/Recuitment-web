<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use App\Models\SavedJob;
use Illuminate\Http\Request;

class SavedJobController extends Controller
{
    public function index()
    {
        $candidate = auth()->user()->candidate;

        $savedJobs = SavedJob::with(['jobPost.company', 'jobPost.category', 'jobPost.location'])
            ->where('candidate_id', $candidate->id)
            ->latest()
            ->paginate(10);

        return view('candidate.saved-jobs.index', compact('savedJobs'));
    }

    public function store(JobPost $job)
    {
        $candidate = auth()->user()->candidate;

        if (!$candidate) {
            return back()->with('error', 'Vui lòng cập nhật hồ sơ ứng viên.');
        }

        if ($candidate->hasSaved($job)) {
            return back()->with('info', 'Việc làm này đã được lưu.');
        }

        SavedJob::create([
            'candidate_id' => $candidate->id,
            'job_post_id' => $job->id,
        ]);

        return back()->with('success', 'Đã lưu việc làm thành công!');
    }

    public function destroy(JobPost $job)
    {
        $candidate = auth()->user()->candidate;

        SavedJob::where('candidate_id', $candidate->id)
            ->where('job_post_id', $job->id)
            ->delete();

        return back()->with('success', 'Đã xóa việc làm khỏi danh sách lưu.');
    }
}
