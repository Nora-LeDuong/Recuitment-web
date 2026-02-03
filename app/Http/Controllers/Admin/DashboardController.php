<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use App\Models\JobPost;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_candidates' => User::where('role', 'candidate')->count(),
            'total_employers' => User::where('role', 'employer')->count(),
            'total_jobs' => JobPost::count(),
            'pending_jobs' => JobPost::where('status', 'pending')->count(),
            'approved_jobs' => JobPost::where('status', 'approved')->count(),
            'total_applications' => Application::count(),
            'total_companies' => Company::count(),
        ];

        $pendingJobs = JobPost::with(['company', 'category', 'location'])
            ->where('status', 'pending')
            ->latest()
            ->take(10)
            ->get();

        $recentUsers = User::latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'pendingJobs', 'recentUsers'));
    }
}
