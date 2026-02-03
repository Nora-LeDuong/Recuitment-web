<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = JobPost::with(['company', 'category', 'location'])
            ->active();

        // Search by keyword
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhereHas('company', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location_id', $request->location);
        }

        // Filter by job type
        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }

        // Filter by experience
        if ($request->filled('experience')) {
            $query->where('experience_required', '<=', $request->experience);
        }

        // Filter by salary
        if ($request->filled('salary_min')) {
            $query->where('salary_max', '>=', $request->salary_min);
        }
        if ($request->filled('salary_max')) {
            $query->where('salary_min', '<=', $request->salary_max);
        }

        // Sort
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'salary_high':
                $query->orderBy('salary_max', 'desc');
                break;
            case 'salary_low':
                $query->orderBy('salary_min', 'asc');
                break;
            default:
                $query->latest();
        }

        $jobs = $query->paginate(12)->withQueryString();

        $categories = Category::where('is_active', true)->get();
        $locations = Location::where('is_active', true)->get();

        return view('jobs.index', compact('jobs', 'categories', 'locations'));
    }

    public function show(JobPost $job)
    {
        if ($job->status !== 'approved') {
            abort(404);
        }

        $job->load(['company', 'category', 'location']);
        $job->incrementViews();

        $relatedJobs = JobPost::with(['company', 'category', 'location'])
            ->active()
            ->where('id', '!=', $job->id)
            ->where(function ($q) use ($job) {
                $q->where('category_id', $job->category_id)
                    ->orWhere('company_id', $job->company_id);
            })
            ->take(4)
            ->get();

        $hasApplied = false;
        $hasSaved = false;

        if (auth()->check() && auth()->user()->isCandidate()) {
            $candidate = auth()->user()->candidate;
            if ($candidate) {
                $hasApplied = $candidate->hasApplied($job);
                $hasSaved = $candidate->hasSaved($job);
            }
        }

        return view('jobs.show', compact('job', 'relatedJobs', 'hasApplied', 'hasSaved'));
    }
}
