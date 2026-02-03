<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\JobPost;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JobPostController extends Controller
{
    public function index()
    {
        $company = auth()->user()->company;

        $jobs = JobPost::where('company_id', $company->id)
            ->withCount('applications')
            ->latest()
            ->paginate(10);

        return view('employer.jobs.index', compact('jobs'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $locations = Location::where('is_active', true)->get();

        return view('employer.jobs.create', compact('categories', 'locations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'salary_type' => 'required|in:hourly,monthly,yearly,negotiable',
            'job_type' => 'required|in:full-time,part-time,contract,internship,remote',
            'experience_required' => 'required|integer|min:0',
            'vacancies' => 'required|integer|min:1',
            'deadline' => 'nullable|date|after:today',
        ]);

        $company = auth()->user()->company;

        JobPost::create([
            'company_id' => $company->id,
            'category_id' => $request->category_id,
            'location_id' => $request->location_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'description' => $request->description,
            'requirements' => $request->requirements,
            'benefits' => $request->benefits,
            'salary_min' => $request->salary_min,
            'salary_max' => $request->salary_max,
            'salary_type' => $request->salary_type,
            'job_type' => $request->job_type,
            'experience_required' => $request->experience_required,
            'vacancies' => $request->vacancies,
            'deadline' => $request->deadline,
            'status' => 'pending',
        ]);

        return redirect()->route('employer.jobs.index')
            ->with('success', 'Đăng tin tuyển dụng thành công! Tin của bạn đang chờ duyệt.');
    }

    public function edit(JobPost $job)
    {
        if ($job->company_id !== auth()->user()->company->id) {
            abort(403);
        }

        $categories = Category::where('is_active', true)->get();
        $locations = Location::where('is_active', true)->get();

        return view('employer.jobs.edit', compact('job', 'categories', 'locations'));
    }

    public function update(Request $request, JobPost $job)
    {
        if ($job->company_id !== auth()->user()->company->id) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'salary_type' => 'required|in:hourly,monthly,yearly,negotiable',
            'job_type' => 'required|in:full-time,part-time,contract,internship,remote',
            'experience_required' => 'required|integer|min:0',
            'vacancies' => 'required|integer|min:1',
            'deadline' => 'nullable|date|after:today',
        ]);

        $job->update($request->only([
            'title',
            'category_id',
            'location_id',
            'description',
            'requirements',
            'benefits',
            'salary_min',
            'salary_max',
            'salary_type',
            'job_type',
            'experience_required',
            'vacancies',
            'deadline'
        ]));

        return redirect()->route('employer.jobs.index')
            ->with('success', 'Cập nhật tin tuyển dụng thành công!');
    }

    public function destroy(JobPost $job)
    {
        if ($job->company_id !== auth()->user()->company->id) {
            abort(403);
        }

        $job->delete();

        return redirect()->route('employer.jobs.index')
            ->with('success', 'Xóa tin tuyển dụng thành công!');
    }

    public function applications(JobPost $job)
    {
        if ($job->company_id !== auth()->user()->company->id) {
            abort(403);
        }

        $applications = $job->applications()
            ->with(['candidate.user', 'cv'])
            ->latest()
            ->paginate(10);

        return view('employer.jobs.applications', compact('job', 'applications'));
    }
}
