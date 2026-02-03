@extends('layouts.app-main')

@section('title', 'Dashboard Nhà tuyển dụng - JobPortal')

@section('content')
    <div class="container py-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="sidebar">
                    <div class="text-center mb-4">
                        <div class="avatar bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 80px; height: 80px; background: var(--primary-gradient) !important;">
                            <span class="text-white fs-2">{{ strtoupper(substr($company->name ?? 'C', 0, 1)) }}</span>
                        </div>
                        <h5 class="mb-1">{{ $company->name ?? 'Công ty' }}</h5>
                        <p class="text-muted small mb-0">Nhà tuyển dụng</p>
                    </div>

                    <nav class="nav flex-column">
                        <a class="nav-link active" href="{{ route('employer.dashboard') }}">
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
                        <a class="nav-link" href="{{ route('profile.edit') }}">
                            <i class="bi bi-gear me-2"></i>Cài đặt
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">Dashboard</h4>
                    <a href="{{ route('employer.jobs.create') }}" class="btn btn-primary-gradient">
                        <i class="bi bi-plus-lg me-2"></i>Đăng tin mới
                    </a>
                </div>

                <!-- Stats -->
                <div class="row g-4 mb-5">
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-4 p-4 text-center" style="box-shadow: var(--card-shadow);">
                            <i class="bi bi-briefcase display-5 text-primary"></i>
                            <h3 class="mt-2 mb-0">{{ $stats['total_jobs'] }}</h3>
                            <small class="text-muted">Tổng tin đăng</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-4 p-4 text-center" style="box-shadow: var(--card-shadow);">
                            <i class="bi bi-check-circle display-5 text-success"></i>
                            <h3 class="mt-2 mb-0">{{ $stats['active_jobs'] }}</h3>
                            <small class="text-muted">Đang hiển thị</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-4 p-4 text-center" style="box-shadow: var(--card-shadow);">
                            <i class="bi bi-hourglass-split display-5 text-warning"></i>
                            <h3 class="mt-2 mb-0">{{ $stats['pending_jobs'] }}</h3>
                            <small class="text-muted">Chờ duyệt</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="bg-white rounded-4 p-4 text-center" style="box-shadow: var(--card-shadow);">
                            <i class="bi bi-people display-5 text-info"></i>
                            <h3 class="mt-2 mb-0">{{ $stats['total_applications'] }}</h3>
                            <small class="text-muted">Đơn ứng tuyển</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Recent Applications -->
                    <div class="col-md-6 mb-4">
                        <div class="bg-white rounded-4 p-4" style="box-shadow: var(--card-shadow);">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Đơn ứng tuyển mới</h5>
                                <span class="badge bg-danger">{{ $stats['new_applications'] }} mới</span>
                            </div>

                            @if($recentApplications->count() > 0)
                                @foreach($recentApplications as $application)
                                    <div class="d-flex align-items-center py-3 border-bottom">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $application->candidate->user->name }}</h6>
                                            <small class="text-muted">Ứng tuyển: {{ $application->jobPost->title }}</small>
                                        </div>
                                        <a href="{{ route('employer.applications.show', $application) }}"
                                            class="btn btn-sm btn-outline-primary">Xem</a>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted text-center py-4">Chưa có đơn ứng tuyển</p>
                            @endif
                        </div>
                    </div>

                    <!-- Recent Jobs -->
                    <div class="col-md-6 mb-4">
                        <div class="bg-white rounded-4 p-4" style="box-shadow: var(--card-shadow);">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Tin tuyển dụng</h5>
                                <a href="{{ route('employer.jobs.index') }}" class="btn btn-sm btn-outline-primary">Xem tất
                                    cả</a>
                            </div>

                            @if($recentJobs->count() > 0)
                                @foreach($recentJobs as $job)
                                    <div class="d-flex align-items-center py-3 border-bottom">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $job->title }}</h6>
                                            <small class="text-muted">{{ $job->applications_count }} ứng viên</small>
                                        </div>
                                        <span
                                            class="badge bg-{{ $job->status === 'approved' ? 'success' : ($job->status === 'pending' ? 'warning' : 'secondary') }}">
                                            {{ $job->status_display }}
                                        </span>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted text-center py-4">Chưa đăng tin tuyển dụng</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection