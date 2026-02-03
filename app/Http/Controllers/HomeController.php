<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use App\Models\Category;
use App\Models\Location;
use App\Models\Company;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredJobs = JobPost::with(['company', 'category', 'location'])
            ->active()
            ->featured()
            ->latest()
            ->take(6)
            ->get();

        $latestJobs = JobPost::with(['company', 'category', 'location'])
            ->active()
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::withCount([
            'jobPosts' => function ($query) {
                $query->where('status', 'approved');
            }
        ])
            ->where('is_active', true)
            ->get();

        $featuredCompanies = Company::withCount([
            'jobPosts' => function ($query) {
                $query->where('status', 'approved');
            }
        ])
            ->where('is_featured', true)
            ->take(6)
            ->get();

        $stats = [
            'total_jobs' => JobPost::active()->count(),
            'total_companies' => Company::count(),
            'total_categories' => Category::where('is_active', true)->count(),
        ];

        return view('home', compact(
            'featuredJobs',
            'latestJobs',
            'categories',
            'featuredCompanies',
            'stats'
        ));
    }
}
