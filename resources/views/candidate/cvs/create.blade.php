@extends('layouts.app-main')

@section('title', 'Tạo CV mới - JobPortal')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white rounded-4 p-4 p-md-5" style="box-shadow: var(--card-shadow);">
                    <h4 class="mb-4">Tạo CV mới</h4>

                    <form action="{{ route('candidate.cvs.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Tiêu đề CV <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}" placeholder="VD: CV Lập trình viên PHP" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Giới thiệu bản thân</label>
                            <textarea name="summary" class="form-control @error('summary') is-invalid @enderror" rows="4"
                                placeholder="Tóm tắt ngắn gọn về bản thân, mục tiêu nghề nghiệp...">{{ old('summary') }}</textarea>
                            @error('summary')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Học vấn</label>
                            <textarea name="education" class="form-control @error('education') is-invalid @enderror"
                                rows="3"
                                placeholder="Bằng cấp, trường học, năm tốt nghiệp...">{{ old('education') }}</textarea>
                            @error('education')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Kinh nghiệm làm việc</label>
                            <textarea name="experience" class="form-control @error('experience') is-invalid @enderror"
                                rows="4"
                                placeholder="Công ty, vị trí, thời gian, công việc chính...">{{ old('experience') }}</textarea>
                            @error('experience')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Kỹ năng</label>
                            <textarea name="skills" class="form-control @error('skills') is-invalid @enderror" rows="3"
                                placeholder="Các kỹ năng chuyên môn, ngôn ngữ lập trình, công cụ...">{{ old('skills') }}</textarea>
                            @error('skills')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">File CV (PDF)</label>
                            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror"
                                accept=".pdf">
                            <small class="text-muted">Tối đa 5MB, chỉ chấp nhận file PDF</small>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input type="checkbox" name="is_default" class="form-check-input" id="is_default" value="1">
                                <label class="form-check-label" for="is_default">Đặt làm CV chính</label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary-gradient">
                                <i class="bi bi-check-lg me-2"></i>Tạo CV
                            </button>
                            <a href="{{ route('candidate.cvs.index') }}" class="btn btn-outline-secondary">Hủy</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection