<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Cv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CvController extends Controller
{
    public function index()
    {
        $candidate = auth()->user()->candidate;
        $cvs = $candidate ? $candidate->cvs()->latest()->get() : collect();

        return view('candidate.cvs.index', compact('cvs'));
    }

    public function create()
    {
        return view('candidate.cvs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'education' => 'nullable|string',
            'experience' => 'nullable|string',
            'skills' => 'nullable|string',
            'file' => 'nullable|mimes:pdf|max:5120',
            'is_default' => 'boolean',
        ]);

        $candidate = auth()->user()->candidate;

        if (!$candidate) {
            $candidate = \App\Models\Candidate::create(['user_id' => auth()->id()]);
        }

        $data = $request->only(['title', 'summary', 'education', 'experience', 'skills']);
        $data['candidate_id'] = $candidate->id;
        $data['is_default'] = $request->boolean('is_default');

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('cvs', 'public');
        }

        // If this is set as default, unset other defaults
        if ($data['is_default']) {
            Cv::where('candidate_id', $candidate->id)->update(['is_default' => false]);
        }

        Cv::create($data);

        return redirect()->route('candidate.cvs.index')
            ->with('success', 'CV đã được tạo thành công!');
    }

    public function edit(Cv $cv)
    {
        $this->authorize('update', $cv);

        return view('candidate.cvs.edit', compact('cv'));
    }

    public function update(Request $request, Cv $cv)
    {
        $this->authorize('update', $cv);

        $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'education' => 'nullable|string',
            'experience' => 'nullable|string',
            'skills' => 'nullable|string',
            'file' => 'nullable|mimes:pdf|max:5120',
            'is_default' => 'boolean',
        ]);

        $data = $request->only(['title', 'summary', 'education', 'experience', 'skills']);
        $data['is_default'] = $request->boolean('is_default');

        if ($request->hasFile('file')) {
            // Delete old file
            if ($cv->file_path) {
                Storage::disk('public')->delete($cv->file_path);
            }
            $data['file_path'] = $request->file('file')->store('cvs', 'public');
        }

        // If this is set as default, unset other defaults
        if ($data['is_default']) {
            Cv::where('candidate_id', $cv->candidate_id)
                ->where('id', '!=', $cv->id)
                ->update(['is_default' => false]);
        }

        $cv->update($data);

        return redirect()->route('candidate.cvs.index')
            ->with('success', 'CV đã được cập nhật thành công!');
    }

    public function destroy(Cv $cv)
    {
        $this->authorize('delete', $cv);

        if ($cv->file_path) {
            Storage::disk('public')->delete($cv->file_path);
        }

        $cv->delete();

        return redirect()->route('candidate.cvs.index')
            ->with('success', 'CV đã được xóa thành công!');
    }
}
