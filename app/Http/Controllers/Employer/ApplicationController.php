<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function updateStatus(Request $request, Application $application)
    {
        $user = Auth::user();
        $company = $user->company;

        // Check if this application belongs to the employer's job
        if ($application->jobPost->company_id !== $company->id) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,reviewed,shortlisted,interviewed,accepted,rejected',
            'employer_notes' => 'nullable|string|max:1000',
        ]);

        $application->update([
            'status' => $request->status,
            'employer_notes' => $request->employer_notes,
        ]);

        return back()->with('success', 'Cập nhật trạng thái ứng viên thành công!');
    }

    public function show(Application $application)
    {
        $user = Auth::user();
        $company = $user->company;

        if ($application->jobPost->company_id !== $company->id) {
            abort(403);
        }

        $application->load(['candidate.user', 'jobPost', 'cv']);

        // Mark as reviewed if still pending
        if ($application->status === 'pending') {
            $application->update(['status' => 'reviewed']);
        }

        return view('employer.applications.show', compact('application'));
    }
}
