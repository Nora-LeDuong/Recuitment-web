@extends('layouts.app-main')

@section('title', 'Dashboard - JobPortal')

@section('content')
    <div class="container py-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="sidebar">
                    <div class="text-center mb-4">
                        <div class="avatar bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 80px; height: 80px; background: var(--primary-gradient) !important;">
                            <span class="text-white fs-2">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        </div>
                        <h5 class="mb-1">{{ auth()->user()->name }}</h5>
                        <p class="text-muted small mb-0">Ứng viên</p>
                    </div>

                    <nav class="nav flex-column">
                        <a class="nav-link active" href="{{ route('candidate.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                        <a class="nav-link" href="{{ route('candidate.cvs.index') }}">
                            <i class="bi bi-file-earmark-person me-2"></i>Quản lý CV
                        </a>
                        <a class="nav-link" href="{{ route('candidate.applications.index') }}">
                            <i class="bi bi-send me-2"></i>Đơn ứng tuyển
                        </a>
                        <a class="nav-link" href="{{ route('candidate.saved-jobs.index') }}">
                            <i class="bi bi-heart me-2"></i>Việc làm đã lưu
                        </a>
                        <a class="nav-link" href="{{ route('profile.edit') }}">
                            <i class="bi bi-gear me-2"></i>Cài đặt
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <h4 class="mb-4">Xin chào, {{ auth()->user()->name }}!</h4>

                <!-- Stats -->
                <div class="row g-4 mb-5">
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-4 p-4 text-center" style="box-shadow: var(--card-shadow);">
                            <i class="bi bi-send display-5 text-primary"></i>
                            <h3 class="mt-2 mb-0">{{ $stats['total_applications'] }}</h3>
                            <small class="text-muted">Đơn ứng tuyển</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-4 p-4 text-center" style="box-shadow: var(--card-shadow);">
                            <i class="bi bi-hourglass-split display-5 text-warning"></i>
                            <h3 class="mt-2 mb-0">{{ $stats['pending_applications'] }}</h3>
                            <small class="text-muted">Chờ phản hồi</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-4 p-4 text-center" style="box-shadow: var(--card-shadow);">
                            <i class="bi bi-heart display-5 text-danger"></i>
                            <h3 class="mt-2 mb-0">{{ $stats['saved_jobs'] }}</h3>
                            <small class="text-muted">Việc làm lưu</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-4 p-4 text-center" style="box-shadow: var(--card-shadow);">
                            <i class="bi bi-file-earmark-text display-5 text-success"></i>
                            <h3 class="mt-2 mb-0">{{ $stats['cvs'] }}</h3>
                            <small class="text-muted">CV của bạn</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Recent Applications -->
                    <div class="col-md-6 mb-4">
                        <div class="bg-white rounded-4 p-4" style="box-shadow: var(--card-shadow);">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Đơn ứng tuyển gần đây</h5>
                                <a href="{{ route('candidate.applications.index') }}"
                                    class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                            </div>

                            @if($recentApplications->count() > 0)
                                @foreach($recentApplications as $application)
                                    <div class="d-flex align-items-center py-3 border-bottom">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $application->jobPost->title }}</h6>
                                            <small class="text-muted">{{ $application->jobPost->company->name }}</small>
                                        </div>
                                        <span
                                            class="badge bg-{{ $application->status_color }}">{{ $application->status_display }}</span>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted text-center py-4">Chưa có đơn ứng tuyển nào</p>
                            @endif
                        </div>
                    </div>

                    <!-- Saved Jobs -->
                    <div class="col-md-6 mb-4">
                        <div class="bg-white rounded-4 p-4" style="box-shadow: var(--card-shadow);">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Việc làm đã lưu</h5>
                                <a href="{{ route('candidate.saved-jobs.index') }}"
                                    class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                            </div>

                            @if($savedJobs->count() > 0)
                                @foreach($savedJobs as $savedJob)
                                    <div class="d-flex align-items-center py-3 border-bottom">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <a href="{{ route('jobs.show', $savedJob->jobPost) }}" class="text-decoration-none">
                                                    {{ $savedJob->jobPost->title }}
                                                </a>
                                            </h6>
                                            <small class="text-muted">{{ $savedJob->jobPost->company->name }}</small>
                                        </div>
                                        <span class="job-tag location">{{ $savedJob->jobPost->location->name }}</span>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted text-center py-4">Chưa lưu việc làm nào</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-4 p-4" style="box-shadow: var(--card-shadow);">
                    <h5 class="mb-3">Thao tác nhanh</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('candidate.cvs.create') }}" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-file-earmark-plus d-block fs-3 mb-2"></i>
                                Tạo CV mới
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('jobs.index') }}" class="btn btn-outline-success w-100 py-3">
                                <i class="bi bi-search d-block fs-3 mb-2"></i>
                                Tìm việc làm
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary w-100 py-3">
                                <i class="bi bi-person-gear d-block fs-3 mb-2"></i>
                                Cập nhật hồ sơ
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection