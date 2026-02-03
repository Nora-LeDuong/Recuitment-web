@extends('layouts.app-main')

@section('title', 'Danh sách ứng viên - {{ $job->title }} - JobPortal')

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
                        <a class="nav-link active" href="{{ route('employer.jobs.index') }}">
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
                    <div>
                        <h4 class="mb-1">Danh sách ứng viên</h4>
                        <p class="text-muted mb-0">{{ $job->title }}</p>
                    </div>
                    <a href="{{ route('employer.jobs.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Quay lại
                    </a>
                </div>

                @if($applications->count() > 0)
                    <div class="bg-white rounded-4 p-4" style="box-shadow: var(--card-shadow);">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Ứng viên</th>
                                        <th>Email</th>
                                        <th>Ngày nộp</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($applications as $application)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar bg-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                                                        style="width: 36px; height: 36px; background: var(--primary-gradient) !important;">
                                                        <span
                                                            class="text-white small">{{ strtoupper(substr($application->candidate->user->name, 0, 1)) }}</span>
                                                    </div>
                                                    <span class="fw-medium">{{ $application->candidate->user->name }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $application->candidate->user->email }}</td>
                                            <td>{{ $application->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <span class="badge bg-{{ $application->status_color }}">
                                                    {{ $application->status_display }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('employer.applications.show', $application) }}"
                                                    class="btn btn-sm btn-primary-gradient">
                                                    <i class="bi bi-eye me-1"></i>Xem
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $applications->links() }}
                        </div>
                    </div>
                @else
                    <div class="text-center py-5 bg-white rounded-4" style="box-shadow: var(--card-shadow);">
                        <i class="bi bi-people display-1 text-muted"></i>
                        <h5 class="mt-3">Chưa có ứng viên</h5>
                        <p class="text-muted">Tin tuyển dụng này chưa có ai ứng tuyển</p>
                        <a href="{{ route('employer.jobs.index') }}" class="btn btn-outline-primary">
                            Quay lại danh sách tin
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection