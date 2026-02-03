@extends('layouts.app-main')

@section('title', 'Chi tiết ứng viên - JobPortal')

@section('content')
    <div class="container py-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="sidebar">
                    <nav class="nav flex-column">
                        <a class="nav-link" href="{{ route('employer.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                        <a class="nav-link" href="{{ route('employer.company.edit') }}">
                            <i class="bi bi-building me-2"></i>Thông tin công ty
                        </a>
                        <a class="nav-link" href="{{ route('employer.jobs.index') }}">
                            <i class="bi bi-briefcase me-2"></i>Tin tuyển dụng
                        </a>
                        <a class="nav-link" href="{{ route('employer.jobs.create') }}">
                            <i class="bi bi-plus-circle me-2"></i>Đăng tin mới
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">Chi tiết ứng viên</h4>
                    <a href="{{ route('employer.jobs.applications', $application->jobPost) }}"
                        class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Quay lại
                    </a>
                </div>

                <div class="row">
                    <!-- Candidate Info -->
                    <div class="col-md-8">
                        <div class="bg-white rounded-4 p-4 mb-4" style="box-shadow: var(--card-shadow);">
                            <div class="d-flex align-items-center mb-4">
                                <div class="avatar bg-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 60px; height: 60px; background: var(--primary-gradient) !important;">
                                    <span
                                        class="text-white fs-4">{{ strtoupper(substr($application->candidate->user->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <h5 class="mb-1">{{ $application->candidate->user->name }}</h5>
                                    <p class="text-muted mb-0">{{ $application->candidate->user->email }}</p>
                                </div>
                            </div>

                            <h6 class="mb-3">Thông tin ứng tuyển</h6>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Vị trí ứng tuyển:</div>
                                <div class="col-sm-8">
                                    <a
                                        href="{{ route('jobs.show', $application->jobPost) }}">{{ $application->jobPost->title }}</a>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Ngày nộp đơn:</div>
                                <div class="col-sm-8">{{ $application->created_at->format('d/m/Y H:i') }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Trạng thái:</div>
                                <div class="col-sm-8">
                                    <span
                                        class="badge bg-{{ $application->status_color }}">{{ $application->status_display }}</span>
                                </div>
                            </div>

                            @if($application->cover_letter)
                                <hr>
                                <h6 class="mb-3">Thư giới thiệu</h6>
                                <div class="p-3 bg-light rounded">
                                    {!! nl2br(e($application->cover_letter)) !!}
                                </div>
                            @endif

                            @if($application->cv)
                                <hr>
                                <h6 class="mb-3">CV đính kèm</h6>
                                <div class="p-3 border rounded">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                            <strong>{{ $application->cv->title }}</strong>
                                        </div>
                                        @if($application->cv->file_path)
                                            <a href="{{ $application->cv->file_url }}" target="_blank"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-download me-1"></i>Tải xuống
                                            </a>
                                        @endif
                                    </div>

                                    @if($application->cv->summary)
                                        <p class="mt-3 mb-0 text-muted small">{{ $application->cv->summary }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="col-md-4">
                        <div class="bg-white rounded-4 p-4 mb-4" style="box-shadow: var(--card-shadow);">
                            <h6 class="mb-3">Cập nhật trạng thái</h6>

                            <form action="{{ route('employer.applications.update-status', $application) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <select name="status" class="form-select">
                                        <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Chờ
                                            xử lý</option>
                                        <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>Đã
                                            xem</option>
                                        <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>Vào danh sách ngắn</option>
                                        <option value="interviewed" {{ $application->status == 'interviewed' ? 'selected' : '' }}>Đã phỏng vấn</option>
                                        <option value="accepted" {{ $application->status == 'accepted' ? 'selected' : '' }}>
                                            Chấp nhận</option>
                                        <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Từ
                                            chối</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Ghi chú nội bộ</label>
                                    <textarea name="employer_notes" class="form-control" rows="3"
                                        placeholder="Ghi chú về ứng viên...">{{ $application->employer_notes }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-primary-gradient w-100">
                                    <i class="bi bi-check-lg me-2"></i>Cập nhật
                                </button>
                            </form>
                        </div>

                        <div class="bg-white rounded-4 p-4" style="box-shadow: var(--card-shadow);">
                            <h6 class="mb-3">Liên hệ ứng viên</h6>
                            <p class="mb-2">
                                <i class="bi bi-envelope me-2"></i>
                                <a
                                    href="mailto:{{ $application->candidate->user->email }}">{{ $application->candidate->user->email }}</a>
                            </p>
                            @if($application->candidate->user->phone)
                                <p class="mb-0">
                                    <i class="bi bi-telephone me-2"></i>
                                    <a
                                        href="tel:{{ $application->candidate->user->phone }}">{{ $application->candidate->user->phone }}</a>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection