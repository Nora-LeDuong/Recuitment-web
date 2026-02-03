<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Candidate;
use App\Models\SavedJob;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $candidate = $user->candidate;

        if (!$candidate) {
            $candidate = Candidate::create(['user_id' => $user->id]);
        }

        $recentApplications = Application::with(['jobPost.company', 'jobPost.location'])
            ->where('candidate_id', $candidate->id)
            ->latest()
            ->take(5)
            ->get();

        $savedJobs = SavedJob::with(['jobPost.company', 'jobPost.location'])
            ->where('candidate_id', $candidate->id)
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'total_applications' => Application::where('candidate_id', $candidate->id)->count(),
            'pending_applications' => Application::where('candidate_id', $candidate->id)->where('status', 'pending')->count(),
            'saved_jobs' => SavedJob::where('candidate_id', $candidate->id)->count(),
            'cvs' => $candidate->cvs()->count(),
        ];

        return view('candidate.dashboard', compact('candidate', 'recentApplications', 'savedJobs', 'stats'));
    }
}
