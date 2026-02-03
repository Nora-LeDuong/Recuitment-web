<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use App\Models\JobPost;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('employer.company.create')
                ->with('info', 'Vui lòng tạo hồ sơ công ty trước.');
        }

        $stats = [
            'total_jobs' => JobPost::where('company_id', $company->id)->count(),
            'active_jobs' => JobPost::where('company_id', $company->id)->where('status', 'approved')->count(),
            'pending_jobs' => JobPost::where('company_id', $company->id)->where('status', 'pending')->count(),
            'total_applications' => Application::whereHas('jobPost', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })->count(),
            'new_applications' => Application::whereHas('jobPost', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })->where('status', 'pending')->count(),
        ];

        $recentApplications = Application::with(['candidate.user', 'jobPost', 'cv'])
            ->whereHas('jobPost', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })
            ->latest()
            ->take(5)
            ->get();

        $recentJobs = JobPost::where('company_id', $company->id)
            ->withCount('applications')
            ->latest()
            ->take(5)
            ->get();

        return view('employer.dashboard', compact('company', 'stats', 'recentApplications', 'recentJobs'));
    }
}
