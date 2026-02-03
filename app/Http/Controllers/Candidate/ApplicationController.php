<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\JobPost;
use App\Models\SavedJob;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        $candidate = auth()->user()->candidate;

        $applications = Application::with(['jobPost.company', 'jobPost.location', 'cv'])
            ->where('candidate_id', $candidate->id)
            ->latest()
            ->paginate(10);

        return view('candidate.applications.index', compact('applications'));
    }

    public function store(Request $request, JobPost $job)
    {
        $candidate = auth()->user()->candidate;

        if (!$candidate) {
            return back()->with('error', 'Vui lòng cập nhật hồ sơ ứng viên trước khi ứng tuyển.');
        }

        // Check if already applied
        if ($candidate->hasApplied($job)) {
            return back()->with('error', 'Bạn đã ứng tuyển vào vị trí này rồi.');
        }

        $request->validate([
            'cv_id' => 'required|exists:cvs,id',
            'cover_letter' => 'nullable|string|max:2000',
        ]);

        Application::create([
            'job_post_id' => $job->id,
            'candidate_id' => $candidate->id,
            'cv_id' => $request->cv_id,
            'cover_letter' => $request->cover_letter,
            'status' => 'pending',
        ]);

        return redirect()->route('jobs.show', $job)
            ->with('success', 'Ứng tuyển thành công! Nhà tuyển dụng sẽ liên hệ với bạn.');
    }

    public function show(Application $application)
    {
        $this->authorize('view', $application);

        $application->load(['jobPost.company', 'cv']);

        return view('candidate.applications.show', compact('application'));
    }
}
